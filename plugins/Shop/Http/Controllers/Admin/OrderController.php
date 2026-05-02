<?php

namespace Plugins\Shop\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Plugins\Shop\Enums\OrderStatus;
use Plugins\Shop\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', '');
        $search = $request->query('search', '');

        $orders = Order::query()
            ->with('user')
            ->when(
                $status !== '' && OrderStatus::tryFrom($status) !== null,
                fn ($q) => $q->where('status', $status),
            )
            ->when(
                $search !== '',
                fn ($q) => $q->where('order_number', 'like', "%{$search}%")
                             ->orWhere('shipping_email', 'like', "%{$search}%")
                             ->orWhere('shipping_name', 'like', "%{$search}%"),
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $statuses = OrderStatus::cases();

        /** @phpstan-ignore argument.type */
        return view('shop::admin.orders.index', compact('orders', 'statuses', 'status', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load('items.product', 'user', 'coupon');

        /** @phpstan-ignore argument.type */
        return view('shop::admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('updateStatus', $order);

        $request->validate([
            'status' => ['required', 'string'],
        ]);

        $newStatus = OrderStatus::tryFrom($request->input('status', ''));

        if ($newStatus === null) {
            return back()->with('error', 'Invalid status.');
        }

        $allowed = $order->status->allowedTransitions();

        if (! in_array($newStatus, $allowed, true)) {
            return back()->with('error', "Cannot transition from '{$order->status->label()}' to '{$newStatus->label()}'.");
        }

        $timestamps = [];

        if ($newStatus === OrderStatus::Shipped) {
            $timestamps['shipped_at'] = now();
        } elseif ($newStatus === OrderStatus::Delivered) {
            $timestamps['delivered_at'] = now();
        }

        $order->update(array_merge(['status' => $newStatus], $timestamps));

        return back()->with('success', "Order status updated to '{$newStatus->label()}'.");
    }
}
