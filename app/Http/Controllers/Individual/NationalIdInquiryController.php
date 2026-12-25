<?php

namespace App\Http\Controllers\Individual;

use App\Http\Controllers\Controller;
use App\Services\Sabteahval\Estelam4Exception;
use App\Services\Sabteahval\Estelam4Support;
use App\Services\Sabteahval\GetEstelam4Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

/**
 * POST /individual-insurance/inquiry/nid — national-ID inquiry inside the purchase wizard.
 * The verified name is stored in the session and returned by the server only; later steps
 * (insured registration) must read it from the session, never from client input.
 */
class NationalIdInquiryController extends Controller
{
    public function __construct(private GetEstelam4Service $service) {}

    public function __invoke(Request $request): JsonResponse
    {
        // The user must have passed OTP (the session key is set by OtpController)
        if (!$request->session()->get('individual.mobile')) {
            return response()->json(['ok' => false, 'message' => 'ابتدا شماره موبایل خود را تأیید کنید.'], 401);
        }

        $nin = Estelam4Support::normalizeNin((string) $request->input('nin'));
        $bd  = Estelam4Support::normalizeBirthDate((string) $request->input('birth_date'));
        if (!$nin) return response()->json(['ok' => false, 'field' => 'nin', 'message' => 'کد ملی معتبر نیست.'], 422);
        if (!$bd)  return response()->json(['ok' => false, 'field' => 'birth_date', 'message' => 'تاریخ تولد معتبر نیست. نمونه: 1368/03/18'], 422);

        // Anti-enumeration: this endpoint maps (national ID + birth date) → identity, so it is limited per verified mobile
        $mobile = (string) $request->session()->get('individual.mobile');
        $dayKey = 'nid-day:' . $mobile;
        $failKey = 'nid-fail:' . $mobile;
        if (RateLimiter::tooManyAttempts($dayKey, 15) || RateLimiter::tooManyAttempts($failKey, 5)) {
            return response()->json(['ok' => false, 'message' => 'تعداد تلاش‌ها زیاد بود. لطفاً بعداً دوباره تلاش کنید.'], 429);
        }
        RateLimiter::hit($dayKey, 86400);

        try {
            $r = $this->service->inquire($nin, $bd);
        } catch (Estelam4Exception $e) {
            if (!$e->retryable) RateLimiter::hit($failKey, 3600);   // wrong ID/birth-date pairs count as failures
            return response()->json(['ok' => false, 'message' => $e->userMessage], $e->retryable ? 503 : 422);
        }

        if ($r->hasExceptions()) {
            return response()->json(['ok' => false, 'message' => 'برای این کد ملی امکان خرید آنلاین وجود ندارد. لطفاً با پشتیبانی تماس بگیرید.'], 422);
        }
        if ($r->isDeceased()) {
            return response()->json(['ok' => false, 'message' => 'امکان ثبت این کد ملی وجود ندارد.'], 422);
        }
        if (!$r->name || !$r->family) {
            return response()->json(['ok' => false, 'message' => 'اطلاعات هویتی یافت نشد.'], 422);
        }

        $verified = $request->session()->get('individual.verified_nids', []);
        $verified[$nin] = $r->toPublicArray() + ['nin' => $nin, 'birth' => $bd, 'at' => now()->timestamp];
        $request->session()->put('individual.verified_nids', $verified);

        return response()->json(['ok' => true, 'person' => $r->toPublicArray()]);
    }
}
