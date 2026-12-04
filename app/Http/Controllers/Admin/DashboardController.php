<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = Order::statusCounts();

        return view('admin.dashboard', [
            'stats'  => [
                'total_orders' => Order::count(),
                'pending'      => $counts['pending'] ?? 0,
                'active'       => ($counts['preparing'] ?? 0) + ($counts['on_the_way'] ?? 0),
                'revenue'      => Order::revenue(),
            ],
            'recent' => Order::query()->latest()->limit(8)->get(),
        ]);
    }

    public function orders(Request $request): View
    {
        $status = (string)$request->query('status', '');
        if (!in_array($status, config('foodhub.order_statuses'), true)) {
            $status = '';
        }

        $orders = Order::query()
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->limit(200)
            ->get();

        return view('admin.orders', ['orders' => $orders, 'status' => $status]);
    }

    public function showOrder(Order $order): View
    {
        return view('admin.order-details', ['order' => $order->load('items')]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', config('foodhub.order_statuses'))],
        ]);

        $order->update(['status' => $data['status']]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order ' . $order->code . ' marked as "' . status_label($data['status']) . '".');
    }
}
