<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Safepay\Safepay;

class SafepayGateway implements PaymentGateway
{
    private ?Safepay $client = null;

    public function __construct(private readonly array $config)
    {
        //
    }

    public function initiate(Order $order): PaymentInitiationResult
    {
        $tokenData = $this->client()->payments->getToken([
            'amount' => (float) $order->total,
        ]);

        $token = $tokenData['token'] ?? null;

        if (! $token) {
            throw new \RuntimeException('Safepay did not return a payment token: '.json_encode($tokenData));
        }

        $checkout = $this->client()->checkout->create([
            'token' => $token,
            'order_id' => $order->order_number,
            'success_url' => route('checkout.confirmation', $order),
            'cancel_url' => route('cart.index'),
            'source' => 'custom',
            'webhooks' => true,
        ]);

        if (($checkout['result'] ?? null) !== 'success' || empty($checkout['redirect'])) {
            throw new \RuntimeException('Safepay checkout session could not be created: '.json_encode($checkout));
        }

        return new PaymentInitiationResult(redirectUrl: $checkout['redirect'], gatewayReference: $token);
    }

    /**
     * Verify a Safepay webhook. Signature verification (HMAC-SHA512 over the
     * `data` object, per the official SDK's Verify::webhook()) is exact and
     * safe to trust. The field names read out of the decoded `data` payload
     * below (order_id / amount / tracker / state) are Safepay's documented
     * convention but were not confirmed against a live sandbox payload during
     * this build — verify them against an actual webhook delivery once
     * sandbox credentials are available, before relying on this in production.
     */
    public function verifyCallback(Request $request): PaymentVerificationResult
    {
        $raw = $request->getContent();
        $signature = $request->header('X-SFPY-Signature') ?? $request->header('X-Sfpy-Signature');

        if (! $raw || ! $signature) {
            return PaymentVerificationResult::failed('Missing webhook body or signature header.');
        }

        try {
            $valid = $this->client()->verify->webhook($raw, $signature);
        } catch (\Throwable $e) {
            return PaymentVerificationResult::failed('Signature verification error: '.$e->getMessage());
        }

        if (! $valid) {
            return PaymentVerificationResult::failed('Invalid webhook signature.');
        }

        $payload = json_decode($raw, true) ?? [];
        $data = $payload['data'] ?? [];

        $orderReference = $data['order_id'] ?? null;
        $gatewayTxnId = $data['tracker'] ?? $data['token'] ?? null;
        $status = $data['state'] ?? $data['status'] ?? null;
        $amount = isset($data['amount']) ? (float) $data['amount'] : null;

        if (! $orderReference || ! $gatewayTxnId) {
            return PaymentVerificationResult::failed('Webhook payload missing order_id/tracker.', $payload);
        }

        $successStates = $this->config['success_states'] ?? ['TRACKER_ENDED', 'COMPLETED', 'PAID', 'SUCCESS'];
        $isSuccess = $status !== null && in_array(strtoupper((string) $status), $successStates, true);

        if (! $isSuccess) {
            return PaymentVerificationResult::failed("Webhook reported non-success state [{$status}].", $payload);
        }

        return new PaymentVerificationResult(
            success: true,
            orderReference: $orderReference,
            gatewayTxnId: $gatewayTxnId,
            amount: $amount,
            rawPayload: $payload,
        );
    }

    public function refund(Payment $payment, float $amount): RefundResult
    {
        // Safepay's PHP SDK does not currently expose a refund endpoint —
        // refunds go through their merchant dashboard until that's added.
        return new RefundResult(success: false, message: 'Refund this payment from the Safepay merchant dashboard; the SDK has no refund API yet.');
    }

    private function client(): Safepay
    {
        return $this->client ??= new Safepay([
            'environment' => $this->config['environment'] ?? 'sandbox',
            'apiKey' => $this->config['apiKey'],
            'v1Secret' => $this->config['v1Secret'],
            'webhookSecret' => $this->config['webhookSecret'],
        ]);
    }
}
