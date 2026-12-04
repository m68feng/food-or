<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (cart_count() === 0) {
            return redirect()
                ->route('home')
                ->with('error', 'Your cart is empty. Add something tasty first!');
        }

        [$subtotal, $deliveryFee, $total] = cart_totals();

        return view('checkout.checkout', [
            'cart'        => cart(),
            'subtotal'    => $subtotal,
            'deliveryFee' => $deliveryFee,
            'total'       => $total,
        ]);
    }

    /** Validate input, create the order and redirect to the confirmation page. */
    public function store(Request $request): RedirectResponse
    {
        if (cart_count() === 0) {
            return redirect()->route('home');
        }

        $data = $request->validate([
            'customer_name'  => ['required', 'string', 'min:3', 'max:120'],
            'phone'          => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'email'          => ['nullable', 'email', 'max:120'],
            'address'        => ['required', 'string', 'min:8', 'max:255'],
            'notes'          => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cod,card'],
            'card_number'    => ['required_if:payment_method,card', 'nullable', 'string', 'regex:/^\d{13,19}$/'],
            'card_expiry'    => ['required_if:payment_method,card', 'nullable', 'string', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
            'card_cvv'       => ['required_if:payment_method,card', 'nullable', 'string', 'regex:/^\d{3,4}$/'],
        ]);

        // Rebuild totals from the database so prices cannot be tampered with.
        $lines    = [];
        $subtotal = 0.0;
        foreach (cart() as $line) {
            $item = FoodItem::find($line['id']);
            if (!$item || !$item->is_available) {
                continue; // item became unavailable mid-checkout
            }
            $qty       = min((int)$line['qty'], 50);
            $price     = (float)$item->price;
            $subtotal += $price * $qty;
            $lines[]   = [
                'food_item_id' => $item->id,
                'name'         => $item->name,
                'price'        => $price,
                'quantity'     => $qty,
            ];
        }

        if ($lines === []) {
            session()->put('cart', []);

            return redirect()
                ->route('home')
                ->with('error', 'Your cart is empty or the items are no longer available.');
        }

        $subtotal    = round($subtotal, 2);
        $deliveryFee = delivery_fee_for($subtotal);

        $order = Order::placeOrder([
            'code'           => Order::uniqueCode(),
            'customer_name'  => $data['customer_name'],
            'phone'          => $data['phone'],
            'email'          => $data['email'] ?? '',
            'address'        => $data['address'],
            'notes'          => $data['notes'] ?? '',
            'payment_method' => $data['payment_method'],
            'subtotal'       => $subtotal,
            'delivery_fee'   => $deliveryFee,
            'total'          => round($subtotal + $deliveryFee, 2),
        ], $lines);

        session()->forget('cart');

        return redirect()->route('orders.confirm', $order->code);
    }
}
