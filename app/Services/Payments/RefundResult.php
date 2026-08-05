<?php

namespace App\Services\Payments;

readonly class RefundResult
{
    public function __construct(
        public bool $success,
        public ?string $message = null,
    ) {
        //
    }
}
