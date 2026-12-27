<?php

namespace App\Http\Controllers\Individual;

use App\Exceptions\GsbException;
use App\Http\Controllers\Controller;
use App\Services\Gsb\CustomerHasShebaIdService;
use App\Services\Gsb\GsbSupport;
use App\Services\Sabteahval\SabteahvalSupport;
use App\Support\Individual\Eligibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

/**
 * POST /individual-insurance/inquiry/sheba — checks that the Sheba belongs to the national ID that
 * already passed the civil-registry inquiry in this session. A positive result is stored in the
 * session; the order step refuses a Sheba that is not stored there.
 */
class ShebaInquiryController extends Controller
{
    public function __construct(private CustomerHasShebaIdService $service) {}

    public function __invoke(Request $request): JsonResponse
    {
        $mobile = (string) $request->session()->get('individual.mobile');
        if ($mobile === '') {
            return $this->fail('ابتدا شماره موبایل خود را تأیید کنید.', 401);
        }

        $nin = SabteahvalSupport::normalizeNin((string) $request->input('nin'));
        $sheba = strtoupper(preg_replace('/\s+/', '', (string) $request->input('sheba')));
        if (!$nin) return $this->fail('کد ملی معتبر نیست.', 422, 'nin');
        if (!Eligibility::validSheba($sheba)) return $this->fail('شماره شبا معتبر نیست.', 422, 'sheba');

        // The national ID must come from this session's civil-registry inquiry
        $ver = $request->session()->get('individual.verified_nids', [])[$nin] ?? null;
        $ttl = (int) config('sabteahval.session_ttl_minutes', 60) * 60;
        if (!$ver || (now()->timestamp - ($ver['at'] ?? 0)) > $ttl) {
            return $this->fail('ابتدا کد ملی و تاریخ تولد را استعلام کنید.', 422, 'nin');
        }

        // Dev servers without credentials only: skip the provider call (orders skip the check too)
        if (!config('gsb.enabled')) {
            return response()->json(['ok' => true, 'matched' => true, 'skipped' => true, 'bank_code' => GsbSupport::bankCode($sheba)]);
        }

        $dayKey = 'sheba-day:' . $mobile;
        $failKey = 'sheba-fail:' . $mobile;
        if (RateLimiter::tooManyAttempts($dayKey, 10) || RateLimiter::tooManyAttempts($failKey, 5)) {
            return $this->fail('تعداد تلاش‌ها زیاد بود. لطفاً بعداً دوباره تلاش کنید.', 429);
        }
        RateLimiter::hit($dayKey, 86400);

        try {
            $matched = $this->service->check($nin, $sheba);
        } catch (GsbException $e) {
            Log::warning('sheba inquiry failed', ['kind' => $e->kind(), 'status' => $e->getStatusCode(), 'codes' => $e->errorCodes()]);

            if ($e->kind() === GsbException::BUSINESS) {
                [$category, $msg] = GsbSupport::mapErrorCode($e->errorCodes()[0] ?? '');
                if ($category !== 'unavailable') {
                    RateLimiter::hit($failKey, 3600);
                    return $this->fail($msg, 422, 'sheba');
                }
                return $this->fail($msg, 503);
            }
            return $this->fail('سرویس استعلام شبا موقتاً در دسترس نیست. لطفاً بعداً تلاش کنید.', 503);
        } catch (\Throwable $e) {
            report($e);
            return $this->fail('ارتباط با سرویس استعلام شبا برقرار نشد. لطفاً دوباره تلاش کنید.', 503);
        }

        if (!$matched) {
            RateLimiter::hit($failKey, 3600);
            return $this->fail(GsbSupport::mapErrorCode('28')[1], 422, 'sheba');
        }

        $all = $request->session()->get('individual.verified_shebas', []);
        $all[$nin] = ['sheba' => $sheba, 'at' => now()->timestamp];
        $request->session()->put('individual.verified_shebas', $all);

        return response()->json(['ok' => true, 'matched' => true, 'bank_code' => GsbSupport::bankCode($sheba)]);
    }

    private function fail(string $message, int $status = 422, ?string $field = null): JsonResponse
    {
        return response()->json(array_filter(['ok' => false, 'message' => $message, 'field' => $field]), $status);
    }
}
