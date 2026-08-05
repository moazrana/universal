<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class CashOnDeliveryGateway implements PaymentGateway
{
    public function initiate(Order $order): PaymentInitiationResult
    {
        return new PaymentInitiationResult(redirectUrl: null, gatewayReference: null);
    }

    public function verifyCallback(Request $request): PaymentVerificationResult
    {
        throw new \LogicException('Cash on Delivery has no webhook callback.');
    }

    public function refund(Payment $payment, float $amount): RefundResult
    {
        return new RefundResult(success: false, message: 'COD refunds are cash and must be handled manually — update the order status once refunded.');
    }
}
