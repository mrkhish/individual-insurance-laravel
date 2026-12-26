<?php

namespace App\Http\Controllers\Individual;

use App\Exceptions\SabteahvalException;
use App\Http\Controllers\Controller;
use App\Services\Sabteahval\GetEstelam3Service;
use App\Services\Sabteahval\SabteahvalSupport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

/**
 * POST /individual-insurance/inquiry/nid — national-ID inquiry inside the purchase wizard.
 * The verified identity is stored in the session; later steps must read it from there,
 * never from client input.
 */
class NationalIdInquiryController extends Controller
{
    public function __construct(private GetEstelam3Service $service) {}

    public function __invoke(Request $request): JsonResponse
    {
        $mobile = (string) $request->session()->get('individual.mobile');
        if ($mobile === '') {
            return response()->json(['ok' => false, 'message' => 'ابتدا شماره موبایل خود را تأیید کنید.'], 401);
        }

        $nin = SabteahvalSupport::normalizeNin((string) $request->input('nin'));
        $bd  = SabteahvalSupport::normalizeBirthDate((string) $request->input('birth_date'));
        if (!$nin) return response()->json(['ok' => false, 'field' => 'nin', 'message' => 'کد ملی معتبر نیست.'], 422);
        if (!$bd)  return response()->json(['ok' => false, 'field' => 'birth_date', 'message' => 'تاریخ تولد معتبر نیست. نمونه: 1368/03/18'], 422);

        // Anti-enumeration limits per verified mobile
        $dayKey = 'nid-day:' . $mobile;
        $failKey = 'nid-fail:' . $mobile;
        if (RateLimiter::tooManyAttempts($dayKey, 15) || RateLimiter::tooManyAttempts($failKey, 5)) {
            return response()->json(['ok' => false, 'message' => 'تعداد تلاش‌ها زیاد بود. لطفاً بعداً دوباره تلاش کنید.'], 429);
        }
        RateLimiter::hit($dayKey, 86400);

        try {
            $r = $this->service->fetchFromArray(['nin' => $nin, 'birthDate' => $bd]);
        } catch (SabteahvalException $e) {
            Log::warning('nid inquiry failed', ['code' => $e->getStatusCode()]);
            if ($e->isGatewayError()) {
                return response()->json(['ok' => false, 'message' => 'سرویس استعلام موقتاً در دسترس نیست. لطفاً بعداً تلاش کنید.'], 503);
            }
            RateLimiter::hit($failKey, 3600);
            [$msg] = SabteahvalSupport::mapError($e->getMessage());
            return response()->json(['ok' => false, 'message' => $msg], 422);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['ok' => false, 'message' => 'ارتباط با سرویس استعلام برقرار نشد. لطفاً دوباره تلاش کنید.'], 503);
        }

        // Exceptions first: for marked national IDs only exceptionMessage is filled
        if ($r->hasExceptions()) {
            return response()->json(['ok' => false, 'message' => 'برای این کد ملی امکان خرید آنلاین وجود ندارد. لطفاً با پشتیبانی تماس بگیرید.'], 422);
        }

        // Success is decided by identity data being present (the Result flag is not reliable in successful replies)
        $name = $r->nameDecoded();
        $family = $r->familyDecoded();
        if (!$name || !$family) {
            RateLimiter::hit($failKey, 3600);
            Log::warning('nid inquiry returned no identity');
            [$msg] = SabteahvalSupport::mapError((string) $r->message);
            return response()->json(['ok' => false, 'message' => $msg], 422);
        }

        // In getEstelam3, deathStatus 1 (or 0) = alive. A death date, or any other status value, blocks the order (fail-safe).
        $dead = !empty($r->deathDate) || ($r->deathStatus !== null && !in_array($r->deathStatus, [0, 1], true));
        if ($dead) {
            return response()->json(['ok' => false, 'message' => 'امکان ثبت این کد ملی وجود ندارد.'], 422);
        }

        $person = [
            'name' => $name,
            'family' => $family,
            'father_name' => $r->fatherNameDecoded(),
            'gender' => null,
            'birth_date' => $bd,
        ];

        $verified = $request->session()->get('individual.verified_nids', []);
        $verified[$nin] = $person + ['nin' => $nin, 'birth' => $bd, 'at' => now()->timestamp];
        $request->session()->put('individual.verified_nids', $verified);

        return response()->json(['ok' => true, 'person' => $person]);
    }
}
