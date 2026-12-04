<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $counts = Order::statusCounts();
        $stats  = [
            'total_orders' => Order::countAll(),
            'pending'      => $counts['pending'] ?? 0,
            'active'       => ($counts['preparing'] ?? 0) + ($counts['on_the_way'] ?? 0),
            'revenue'      => Order::revenue(),
        ];
        $recent = Order::latest(8);
        $this->view('admin.dashboard', compact('stats', 'recent'));
    }

    public function orders(): void
    {
        $this->requireAdmin();
        $status = trim((string)($_GET['status'] ?? ''));
        $allowed = (array)config('order_statuses');
        if (!in_array($status, $allowed, true)) {
            $status = '';
        }
        $orders = Order::all($status);
        $this->view('admin.orders', compact('orders', 'status'));
    }

    public function showOrder(string $id): void
    {
        $this->requireAdmin();
        $order = Order::find((int)$id);
        if (!$order) {
            flash('error', 'Order not found.');
            redirect('admin/orders');
        }
        $items = Order::items((int)$order['id']);
        $this->view('admin.order-details', ['order' => $order, 'items' => $items]);
    }

    public function updateStatus(string $id): void
    {
        $this->requireAdmin();
        $order = Order::find((int)$id);
        if (!$order) {
            flash('error', 'Order not found.');
            redirect('admin/orders');
        }
        $status = (string)$this->input('status');
        Order::updateStatus((int)$id, $status);
        flash('success', 'Order ' . $order['code'] . ' marked as "' . status_label($status) . '".');
        redirect('admin/orders/' . (int)$id);
    }

    protected function requireAdmin(): void
    {
        if (!is_admin()) {
            flash('error', 'Please log in to access the admin panel.');
            redirect('admin/login');
        }
    }
}
