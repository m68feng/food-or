<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(): View
    {
        [$subtotal, $deliveryFee, $total] = cart_totals();

        return view('cart.cart', [
            'cart'        => cart(),
            'subtotal'    => $subtotal,
            'deliveryFee' => $deliveryFee,
            'total'       => $total,
        ]);
    }

    /** Add an item to the session cart (supports AJAX). */
    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:food_items,id'],
            'qty'     => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);
        $qty = $data['qty'] ?? 1;

        $item = FoodItem::findOrFail($data['item_id']);
        if (!$item->is_available) {
            return $this->respond('error', 'Sorry, this item is not available right now.');
        }

        $cart = cart();
        if (isset($cart[$item->id])) {
            $cart[$item->id]['qty'] += $qty;
        } else {
            $cart[$item->id] = [
                'id'    => $item->id,
                'name'  => $item->name,
                'price' => (float)$item->price,
                'image' => $item->image,
                'qty'   => $qty,
            ];
        }
        session()->put('cart', $cart);

        return $this->respond('success', $item->name . ' added to your cart');
    }

    /** Update a line quantity; qty 0 removes the line. */
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'item_id' => ['required', 'integer'],
            'qty'     => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $cart = cart();
        if (!isset($cart[$data['item_id']])) {
            return $this->respond('error', 'Item not found in cart.');
        }
        if ($data['qty'] === 0) {
            unset($cart[$data['item_id']]);
        } else {
            $cart[$data['item_id']]['qty'] = $data['qty'];
        }
        session()->put('cart', $cart);

        return $this->respond('success', 'Cart updated.');
    }

    public function remove(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['item_id' => ['required', 'integer']]);

        $cart = cart();
        unset($cart[$data['item_id']]);
        session()->put('cart', $cart);

        return $this->respond('success', 'Item removed from cart.');
    }

    public function clear(): JsonResponse|RedirectResponse
    {
        session()->put('cart', []);

        return $this->respond('success', 'Cart cleared.');
    }

    /** JSON for AJAX, or redirect back with a flash for plain posts. */
    private function respond(string $type, string $message): JsonResponse|RedirectResponse
    {
        if (request()->header('X-Requested-With') === 'fetch') {
            return response()->json([
                'ok'       => $type === 'success',
                'message'  => $message,
                'count'    => cart_count(),
                'subtotal' => cart_subtotal(),
            ]);
        }

        return redirect()->route('cart.index')->with($type, $message);
    }
}
