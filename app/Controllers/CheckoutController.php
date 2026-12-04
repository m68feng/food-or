<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\FoodItem;
use App\Models\Order;

class CheckoutController extends Controller
{
    public function index(): void
    {
        if (cart_count() === 0) {
            flash('error', 'Your cart is empty. Add something tasty first!');
            redirect('');
        }
        $cart        = cart_items();
        $subtotal    = cart_subtotal();
        $deliveryFee = delivery_fee_for($subtotal);
        $total       = round($subtotal + $deliveryFee, 2);
        $this->view('checkout.checkout', compact('cart', 'subtotal', 'deliveryFee', 'total'));
    }

    /** Validate input, create the order and redirect to the confirmation page. */
    public function store(): void
    {
        if (cart_count() === 0) {
            redirect('');
        }

        $data = [
            'customer_name'  => trim((string)$this->input('customer_name')),
            'phone'          => trim((string)$this->input('phone')),
            'email'          => trim((string)$this->input('email')),
            'address'        => trim((string)$this->input('address')),
            'notes'          => trim((string)$this->input('notes')),
            'payment_method' => $this->input('payment_method') === 'card' ? 'card' : 'cod',
            'card_number'    => preg_replace('/\s+/', '', (string)$this->input('card_number')),
            'card_expiry'    => trim((string)$this->input('card_expiry')),
            'card_cvv'       => trim((string)$this->input('card_cvv')),
        ];

        $errors = [];
        if (mb_strlen($data['customer_name']) < 3) {
            $errors[] = 'Please enter your full name (min. 3 characters).';
        }
        if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $data['phone'])) {
            $errors[] = 'Please enter a valid phone number.';
        }
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (mb_strlen($data['address']) < 8) {
            $errors[] = 'Please enter a delivery address (min. 8 characters).';
        }
        if ($data['payment_method'] === 'card') {
            if (!preg_match('/^\d{13,19}$/', $data['card_number'])) {
                $errors[] = 'Card number looks invalid (13-19 digits).';
            }
            if (!preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $data['card_expiry'])) {
                $errors[] = 'Card expiry must be in MM/YY format.';
            }
            if (!preg_match('/^\d{3,4}$/', $data['card_cvv'])) {
                $errors[] = 'CVV must be 3 or 4 digits.';
            }
        }

        if ($errors) {
            keep_old([
                'customer_name' => $data['customer_name'], 'phone' => $data['phone'],
                'email' => $data['email'], 'address' => $data['address'],
                'notes' => $data['notes'], 'payment_method' => $data['payment_method'],
            ]);
            flash('error', implode(' ', $errors));
            redirect('checkout');
        }

        // Rebuild totals from the database so prices cannot be tampered with.
        $lines = [];
        $subtotal = 0.0;
        foreach (cart_items() as $line) {
            $item = FoodItem::find((int)$line['id']);
            if (!$item || !(int)$item['is_available']) {
                continue; // item became unavailable mid-checkout
            }
            $qty       = min((int)$line['qty'], 50);
            $price     = (float)$item['price'];
            $subtotal += $price * $qty;
            $lines[]   = [
                'food_item_id' => (int)$item['id'],
                'name'         => $item['name'],
                'price'        => $price,
                'quantity'     => $qty,
            ];
        }

        if (!$lines) {
            $_SESSION['cart'] = [];
            flash('error', 'Your cart is empty or the items are no longer available.');
            redirect('');
        }

        $subtotal   = round($subtotal, 2);
        $deliveryFee = delivery_fee_for($subtotal);

        $code = Order::create([
            'customer_name'  => $data['customer_name'],
            'phone'          => $data['phone'],
            'email'          => $data['email'],
            'address'        => $data['address'],
            'notes'          => $data['notes'],
            'payment_method' => $data['payment_method'],
            'subtotal'       => $subtotal,
            'delivery_fee'   => $deliveryFee,
            'total'          => round($subtotal + $deliveryFee, 2),
        ], $lines);

        $_SESSION['cart'] = [];
        clear_old();
        redirect('order/confirm/' . $code);
    }
}
