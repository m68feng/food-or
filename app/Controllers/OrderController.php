<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function confirm(string $code): void
    {
        $order = Order::findByCode(strtoupper($code));
        if (!$order) {
            flash('error', 'Order not found.');
            redirect('');
        }
        $items = Order::items((int)$order['id']);
        $this->view('orders.confirm', ['order' => $order, 'items' => $items]);
    }

    public function details(string $code): void
    {
        $order = Order::findByCode(strtoupper($code));
        if (!$order) {
            flash('error', 'We could not find order ' . htmlspecialchars($code) . '.');
            redirect('track');
        }
        $items = Order::items((int)$order['id']);
        $this->view('orders.details', ['order' => $order, 'items' => $items]);
    }

    public function trackForm(): void
    {
        $this->view('orders.track');
    }

    public function trackSubmit(): void
    {
        $code = strtoupper(trim((string)$this->input('code')));
        if ($code === '') {
            flash('error', 'Please enter your order code.');
            redirect('track');
        }
        if (Order::findByCode($code)) {
            redirect('order/' . $code);
        }
        flash('error', 'No order found with code "' . $code . '". Check the code and try again.');
        redirect('track');
    }
}
