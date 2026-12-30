<?php

namespace App\Services\Insurance;

use App\Models\Individual\Order;
use App\Support\Individual\Eligibility;
use App\Support\Individual\Jalali;

/**
 * Re-validates a stored order right before contract acceptance (and, later, payment).
 * Everything is recomputed from the database (never from what the browser sends or what was true at step 2).
 */
class CheckoutGuard
{
    /**
     * @return array{error:?array{message:string,step:int}, price:?array{full:int,final:int}}
     */
    public function evaluate(Order $order): array
    {
        $ins = $order->insured;
        $health = $order->health;
        if (!$ins || !$health || !$health->passed) {
            return ['error' => ['message' => 'مراحل قبلی سفارش تکمیل نشده است.', 'step' => 2], 'price' => null];
        }

        $error = Eligibility::recheck([
            'age_group' => $order->age_group,
            'birth' => $ins->birth_date,
            'gender' => $ins->gender,
            'height' => $ins->height_cm,
            'weight' => $ins->weight_kg,
            'answers' => (array) $health->answers,
            'guardian_sheba' => $order->guardian_sheba,
            'today' => Jalali::today(),
        ], config('individual_health'));

        if (!$error && config('gsb.enabled') && !$ins->sheba_verified_at) {
            $error = ['message' => 'شماره شبا هنوز تأیید نشده است. مشخصات را دوباره ثبت کنید.', 'step' => 2];
        }

        $price = app(OrderPricing::class)->price(
            $order->plan_slug, $order->age_group, (int) $order->franchise, (bool) $order->has_base_insurance, false
        );

        return ['error' => $error, 'price' => $price];
    }
}
