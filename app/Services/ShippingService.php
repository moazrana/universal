<?php

namespace App\Services;

use App\Models\Cart;

class ShippingService
{
    public function estimate(Cart $cart, ?string $province = null): float
    {
        if ($cart->items->isEmpty()) {
            return 0.0;
        }

        $subtotal = $cart->subtotal();

        if ($subtotal >= (float) config('shipping.free_shipping_threshold')) {
            return 0.0;
        }

        return $this->rateForProvince($province);
    }

    public function rateForProvince(?string $province): float
    {
        if (! $province) {
            return (float) config('shipping.default_rate');
        }

        $rates = config('shipping.zone_rates');
        $key = strtolower(trim($province));

        return (float) ($rates[$key] ?? config('shipping.default_rate'));
    }
}
