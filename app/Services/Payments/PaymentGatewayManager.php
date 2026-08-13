<?php

namespace App\Services\Payments;

class PaymentGatewayManager
{
    public function driver(string $name): PaymentGateway
    {
        return match ($name) {
            'cod' => new CashOnDeliveryGateway,
            'safepay' => new SafepayGateway(PaymentSettings::safepayConfig()),
            default => throw new \InvalidArgumentException("Unknown payment gateway [{$name}]."),
        };
    }
}
