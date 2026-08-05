<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

interface PaymentGateway
{
    /**
     * Create a payment session for the order. For gateways with no external
     * step (e.g. Cash on Delivery) this returns a result with no redirect URL.
     */
    public function initiate(Order $order): PaymentInitiationResult;

    /**
     * Verify a gateway webhook/callback. MUST validate the signature before
     * trusting anything in the request — never mark an order paid off an
     * unverified callback.
     */
    public function verifyCallback(Request $request): PaymentVerificationResult;

    public function refund(Payment $payment, float $amount): RefundResult;
}
