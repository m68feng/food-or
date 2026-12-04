<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\FoodItem;

class CartController extends Controller
{
    /** Cart page. */
    public function index(): void
    {
        $cart       = cart_items();
        $subtotal   = cart_subtotal();
        $deliveryFee = delivery_fee_for($subtotal);
        $total      = round($subtotal + $deliveryFee, 2);
        $this->view('cart.cart', compact('cart', 'subtotal', 'deliveryFee', 'total'));
    }

    /** Add an item to the session cart (supports AJAX). */
    public function add(): void
    {
        $id  = (int)$this->input('item_id');
        $qty = max(1, (int)$this->input('qty', 1));

        $item = FoodItem::find($id);
        if (!$item || !(int)$item['is_available']) {
            $this->respond('error', 'Sorry, this item is not available right now.');
        }

        $cart = cart_items();
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'id'    => $id,
                'name'  => $item['name'],
                'price' => (float)$item['price'],
                'image' => $item['image'],
                'qty'   => $qty,
            ];
        }
        $_SESSION['cart'] = $cart;

        $this->respond('success', $item['name'] . ' added to your cart');
    }

    /** Update a line quantity; qty 0 removes the line. */
    public function update(): void
    {
        $id  = (int)$this->input('item_id');
        $qty = (int)$this->input('qty', 1);
        $cart = cart_items();

        if (!isset($cart[$id])) {
            $this->respond('error', 'Item not found in cart.');
        }
        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['qty'] = min($qty, 50);
        }
        $_SESSION['cart'] = $cart;

        $this->respond('success', 'Cart updated.');
    }

    public function remove(): void
    {
        $id = (int)$this->input('item_id');
        $cart = cart_items();
        unset($cart[$id]);
        $_SESSION['cart'] = $cart;
        $this->respond('success', 'Item removed from cart.');
    }

    public function clear(): void
    {
        $_SESSION['cart'] = [];
        $this->respond('success', 'Cart cleared.');
    }

    /** JSON for AJAX, or redirect back with a flash for plain posts. */
    private function respond(string $type, string $message): void
    {
        if ($this->isAjax()) {
            $this->json([
                'ok'      => $type === 'success',
                'message' => $message,
                'count'   => cart_count(),
                'subtotal'=> cart_subtotal(),
            ]);
        }
        flash($type, $message);
        redirect('cart');
    }
}
