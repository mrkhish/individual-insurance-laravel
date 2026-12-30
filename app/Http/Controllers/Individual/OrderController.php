<?php

namespace App\Http\Controllers\Individual;

use App\Http\Controllers\Controller;
use App\Models\Individual\Order;
use App\Models\Individual\OrderHealth;
use App\Models\Individual\OrderInsured;
use App\Services\Insurance\OrderPricing;
use App\Support\Individual\Eligibility;
use App\Support\Individual\Jalali;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Step 1 (plan selection) → step 2 (insured details) → step 3 (health self-declaration).
 * Every order is addressed by tracking_code and guarded by ownership (the OTP-verified mobile in the session).
 */
class OrderController extends Controller
{
    private const PLANS_FALLBACK = ['basic', 'standard', 'plus', 'vip'];
    private const PROVINCES_MAX = 40;

    private function mobile(Request $r): ?string
    {
        return $r->session()->get('individual.mobile');
    }

    private function fail(string $msg, int $status = 422, array $extra = []): JsonResponse
    {
        return response()->json(['ok' => false, 'message' => $msg] + $extra, $status);
    }

    private function own(Request $r, string $code): ?Order
    {
        $m = $this->mobile($r);
        if (!preg_match('/^IN-[A-F0-9]{8}$/', $code)) return null;
        return $m ? Order::where('tracking_code', $code)->where('mobile', $m)->first() : null;
    }

    /** POST /orders — step 1: create or update the draft order */
    public function store(Request $r, OrderPricing $pricing): JsonResponse
    {
        $mobile = $this->mobile($r);
        if (!$mobile) return $this->fail('ابتدا شماره موبایل خود را تأیید کنید.', 401);

        $d = $r->validate([
            'plan'      => ['required', 'string', 'max:40', 'regex:/^[a-z0-9_-]+$/i'],
            'age'       => ['required', 'in:0-18,19-50,51-65'],
            'franchise' => ['required', 'integer', 'between:0,100'],
            'has_base'  => ['required', 'boolean'],
            'insurer'   => ['nullable', 'string', 'max:80'],
            'guardian_sheba' => ['nullable', 'string', 'max:26'],
            'discount_code'  => ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9-]*$/'],
        ]);

        if ($d['has_base'] && empty($d['insurer'])) return $this->fail('بیمه‌گر پایه را انتخاب کنید.');
        $guardian = null;
        if ($d['age'] === '0-18') {
            $guardian = strtoupper((string) ($d['guardian_sheba'] ?? ''));
            if (!Eligibility::validSheba($guardian)) return $this->fail('شماره شبای سرپرست معتبر نیست.');
        }

        $price = $pricing->price($d['plan'], $d['age'], (int) $d['franchise'], (bool) $d['has_base'], false);

        $order = null;
        if ($cur = $r->session()->get('individual.order')) {
            $order = Order::where('tracking_code', $cur)->where('mobile', $mobile)->where('status', 'draft')->first();
        }
        $order ??= new Order(['tracking_code' => Order::newTrackingCode(), 'mobile' => $mobile, 'status' => 'draft']);
        $order->fill([
            'plan_slug' => $d['plan'], 'age_group' => $d['age'], 'franchise' => (int) $d['franchise'],
            'has_base_insurance' => (bool) $d['has_base'], 'base_insurer' => $d['has_base'] ? $d['insurer'] : null,
            'guardian_sheba' => $guardian,
            'discount_code_claimed' => $d['discount_code'] ? strtoupper($d['discount_code']) : null,
            'discount_verified' => false,   // TODO: verify once a discount-code table exists
            'premium_full' => $price['full'] ?? null, 'premium_final' => $price['final'] ?? null,
            'price_verified' => (bool) $price,
            'contract_accepted_at' => null, 'contract_price' => null,   // a changed selection needs a new confirmation
        ])->save();
        $r->session()->put('individual.order', $order->tracking_code);

        return response()->json(['ok' => true, 'tracking_code' => $order->tracking_code, 'price_verified' => $order->price_verified]);
    }

    /** PUT /orders/{code}/insured — step 2 */
    public function insured(Request $r, string $code): JsonResponse
    {
        $order = $this->own($r, $code);
        if (!$order || $order->status !== 'draft') return $this->fail('سفارش یافت نشد.', 404);

        $d = $r->validate([
            'nin' => ['required', 'string', 'size:10'], 'birth_date' => ['required', 'string'],
            'gender' => ['required', 'in:مرد,زن'], 'marital' => ['required', 'string', 'max:10'],
            'height' => ['required', 'integer', 'between:100,230'], 'weight' => ['required', 'integer', 'between:10,300'],
            'contact_mobile' => ['required', 'regex:/^09\d{9}$/'],
            'province' => ['required', 'string', 'max:' . self::PROVINCES_MAX],
            'address' => ['required', 'string', 'min:8', 'max:500'],
            'sheba' => ['required', 'string', 'max:26'],
        ]);

        // Identity comes only from the civil-registry inquiry stored in this session (never from client input)
        $ver = $r->session()->get('individual.verified_nids', [])[$d['nin']] ?? null;
        $ttl = (int) config('sabteahval.session_ttl_minutes', 60) * 60;
        if (!$ver || (now()->timestamp - ($ver['at'] ?? 0)) > $ttl) {
            return $this->fail('استعلام کد ملی منقضی شده یا انجام نشده است. دوباره کد ملی و تاریخ تولد را وارد کنید.');
        }
        $bd = preg_replace('/\D/', '', $d['birth_date']);
        if (strlen($bd) !== 8 || ($ver['birth'] ?? null) !== $bd) {
            return $this->fail('تاریخ تولد با تاریخ استعلام‌شده مطابقت ندارد.');
        }
        [$by, $bm, $bday] = [(int) substr($bd, 0, 4), (int) substr($bd, 4, 2), (int) substr($bd, 6, 2)];
        if (!Jalali::valid($by, $bm, $bday)) return $this->fail('تاریخ تولد معتبر نیست.');

        $group = Eligibility::ageGroup(Jalali::age($by, $bm, $bday, Jalali::today()));
        if (!$group) return $this->fail('سن بیمه‌شده خارج از محدوده‌ی قابل صدور آنلاین (تا ۶۵ سال) است.');
        if ($group !== $order->age_group) {
            return $this->fail('گروه سنی انتخاب‌شده در مرحله‌ی قبل با تاریخ تولد مطابقت ندارد. به مرحله‌ی انتخاب طرح برگردید و گروه سنی صحیح را انتخاب کنید.', 422, ['field' => 'age_group', 'expected' => $group]);
        }
        if (Eligibility::bmiBlocked((int) $d['height'], (int) $d['weight'])) {
            return $this->fail('با توجه به شاخص توده بدنی (BMI بیشتر از ۳۵) امکان صدور بیمه‌نامه آنلاین وجود ندارد.');
        }
        $sheba = strtoupper($d['sheba']);
        if (!Eligibility::validSheba($sheba)) return $this->fail('شماره شبا معتبر نیست.');
        // The Sheba must have passed the Central Bank ownership check for THIS national ID in this session
        if (config('gsb.enabled')) {
            $vs = $r->session()->get('individual.verified_shebas', [])[$d['nin']] ?? null;
            $gsbTtl = (int) config('gsb.session_ttl_minutes', 60) * 60;
            if (!$vs || !hash_equals((string) $vs['sheba'], $sheba) || (now()->timestamp - ($vs['at'] ?? 0)) > $gsbTtl) {
                return $this->fail('استعلام شماره شبا انجام نشده یا منقضی شده است. شماره شبا را دوباره وارد کنید.', 422, ['field' => 'sheba']);
            }
        }

        OrderInsured::updateOrCreate(['order_id' => $order->id], [
            'nin' => $d['nin'], 'nin_hash' => OrderInsured::ninHash($d['nin']),
            'first_name' => $ver['name'], 'last_name' => $ver['family'], 'father_name' => $ver['father_name'] ?? null,
            'birth_date' => $bd, 'gender' => $d['gender'], 'marital' => $d['marital'],
            'height_cm' => (int) $d['height'], 'weight_kg' => (int) $d['weight'],
            'bmi' => Eligibility::bmi((int) $d['height'], (int) $d['weight']),
            'contact_mobile' => $d['contact_mobile'], 'province' => $d['province'],
            'address' => $d['address'], 'sheba' => $sheba,
            'sheba_verified_at' => config('gsb.enabled') ? now() : null,
        ]);
        // Changed details: the accepted contract is void
        $order->resetCheckout();
        OrderHealth::where('order_id', $order->id)->delete();   // changed details = questionnaire must be answered again

        return response()->json(['ok' => true]);
    }

    /** POST /orders/{code}/health — step 3 */
    public function health(Request $r, string $code): JsonResponse
    {
        $order = $this->own($r, $code);
        if (!$order || $order->status !== 'draft' || !$order->insured) return $this->fail('سفارش یافت نشد.', 404);

        $answers = $r->validate(['answers' => ['required', 'array'], 'answers.*' => ['in:0,1']])['answers'];
        $res = Eligibility::health(config('individual_health'), $order->insured->gender, $answers);
        if (!$res['complete']) return $this->fail('به همه‌ی گروه‌های پرسشنامه پاسخ دهید.');

        $passed = $res['blocked'] === [];
        DB::transaction(function () use ($order, $answers, $res, $passed) {
            // store only the answers of groups relevant to the insured's gender
            $keep = array_intersect_key($answers, array_flip(Eligibility::groupsFor(config('individual_health'), $order->insured->gender)));
            OrderHealth::updateOrCreate(['order_id' => $order->id], ['answers' => $keep, 'passed' => $passed]);
            $order->update($passed
                ? ['status' => 'draft', 'health_passed_at' => now()]
                : ['status' => 'ineligible']);
        });

        if ($passed) $order->resetCheckout();   // new answers = the contract must be confirmed again

        if (!$passed) {
            return $this->fail('امکان صدور بیمه‌نامه آنلاین برای شما وجود ندارد. برای بررسی با شعب یا نمایندگان تماس بگیرید.', 422, ['blocked' => $res['blocked']]);
        }
        return response()->json(['ok' => true]);
    }
}
