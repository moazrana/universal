<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Order::class);

        $orders = Order::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->string('q');

                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhere('billing_address->email', 'like', "%{$search}%")
                        ->orWhere('billing_address->phone', 'like', "%{$search}%");
                });
            })
            ->latest('placed_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => $this->statuses(),
            'filters' => $request->only(['status', 'q']),
        ]);
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load(['items.product', 'payments', 'user']);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => $this->statuses(),
            'paymentStatuses' => ['unpaid', 'paid', 'failed', 'refunded', 'cod_pending'],
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $data = $request->validated();

        $order->update($data);

        if ($order->payment_method === 'cod' && $data['payment_status'] === 'paid') {
            $order->payments()->where('gateway', 'cod')->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        return redirect()->route('admin.orders.show', $order)->with('status', 'Order updated.');
    }

    public function invoice(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load('items');

        return view('admin.orders.invoice', ['order' => $order]);
    }

    private function statuses(): array
    {
        return [
            'pending', 'awaiting_payment', 'paid', 'processing',
            'shipped', 'completed', 'cancelled', 'refunded', 'on_hold',
        ];
    }
}
