<?php

namespace App\Services\Payments;

readonly class PaymentInitiationResult
{
    public function __construct(
        public ?string $redirectUrl,
        public ?string $gatewayReference,
    ) {
        //
    }

    public function requiresRedirect(): bool
    {
        return $this->redirectUrl !== null;
    }
}
