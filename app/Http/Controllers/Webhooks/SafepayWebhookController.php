<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class SafepayWebhookController extends Controller
{
    public function handle(Request $request, PaymentGatewayManager $gateways, OrderService $orderService): Response
    {
        $result = $gateways->driver('safepay')->verifyCallback($request);

        if (! $result->success) {
            Log::warning('Safepay webhook rejected', [
                'reason' => $result->failureReason,
                'payload' => $result->rawPayload,
            ]);

            return response()->noContent(400);
        }

        $order = Order::where('order_number', $result->orderReference)->first();

        if (! $order) {
            Log::warning('Safepay webhook: order not found', ['order_reference' => $result->orderReference]);

            return response()->noContent(404);
        }

        $payment = $order->payments()->where('gateway', 'safepay')->latest()->first();

        if (! $payment) {
            Log::warning('Safepay webhook: no payment record on order', ['order_id' => $order->id]);

            return response()->noContent(404);
        }

        if ($result->amount !== null && round($result->amount, 2) !== round((float) $order->total, 2)) {
            Log::error('Safepay webhook amount mismatch', [
                'order_id' => $order->id,
                'expected' => $order->total,
                'reported' => $result->amount,
            ]);

            return response()->noContent(422);
        }

        $orderService->confirmOnlinePayment($order, $payment, $result);

        return response()->noContent();
    }
}
