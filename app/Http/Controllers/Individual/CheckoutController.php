<?php

namespace App\Http\Controllers\Individual;

use App\Http\Controllers\Controller;
use App\Models\Individual\Order;
use App\Services\Insurance\CheckoutGuard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Step 4 — contract confirmation.
 *
 * Before the customer's acceptance is stored, every eligibility rule is re-run from the database (the data, the
 * date or the catalog may have changed since steps 1–3). The accepted contract/quote is valid for
 * config('checkout.contract_valid_hours'); changing anything in steps 1–3 voids it.
 */
class CheckoutController extends Controller
{
    public function __construct(private CheckoutGuard $guard) {}

    private function fail(string $msg, int $status = 422, array $extra = []): JsonResponse
    {
        return response()->json(['ok' => false, 'message' => $msg] + $extra, $status);
    }

    private function own(Request $r, string $code): ?Order
    {
        $m = $r->session()->get('individual.mobile');
        if (!$m || !preg_match('/^IN-[A-F0-9]{8}$/', $code)) return null;
        return Order::where('tracking_code', $code)->where('mobile', $m)->first();
    }

    /** POST /orders/{code}/contract */
    public function contract(Request $r, string $code): JsonResponse
    {
        $order = $this->own($r, $code);
        if (!$order || $order->status !== 'draft') return $this->fail('سفارش یافت نشد.', 404);
        $r->validate(['accepted' => ['required', 'accepted']]);

        $e = $this->guard->evaluate($order);
        if ($e['error']) return $this->fail($e['error']['message'], 422, ['step' => $e['error']['step']]);

        $price = $e['price'];
        $order->update([
            'contract_version' => (string) config('checkout.contract_version', '1.0'),
            'contract_accepted_at' => now(),
            'contract_price' => $price['final'] ?? null,
            'premium_full' => $price['full'] ?? $order->premium_full,
            'premium_final' => $price['final'] ?? $order->premium_final,
            'price_verified' => (bool) $price,
        ]);

        return response()->json(['ok' => true, 'price' => $price['final'] ?? null, 'price_verified' => (bool) $price]);
    }
}
