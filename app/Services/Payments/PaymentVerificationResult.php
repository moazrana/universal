<?php

namespace App\Services\Payments;

readonly class PaymentVerificationResult
{
    public function __construct(
        public bool $success,
        public ?string $orderReference = null,
        public ?string $gatewayTxnId = null,
        public ?float $amount = null,
        public array $rawPayload = [],
        public ?string $failureReason = null,
    ) {
        //
    }

    public static function failed(string $reason, array $rawPayload = []): self
    {
        return new self(success: false, rawPayload: $rawPayload, failureReason: $reason);
    }
}
