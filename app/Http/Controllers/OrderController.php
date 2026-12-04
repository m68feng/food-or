<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function confirm(string $code): View|RedirectResponse
    {
        $order = Order::query()->where('code', strtoupper($code))->with('items')->first();
        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        return view('orders.confirm', ['order' => $order]);
    }

    public function details(string $code): View|RedirectResponse
    {
        $order = Order::query()->where('code', strtoupper($code))->with('items')->first();
        if (!$order) {
            return redirect()
                ->route('track')
                ->with('error', 'We could not find order ' . e($code) . '.');
        }

        return view('orders.details', ['order' => $order]);
    }

    public function trackForm(): View
    {
        return view('orders.track');
    }

    public function trackSubmit(Request $request): RedirectResponse
    {
        $code = strtoupper(trim((string)$request->input('code')));

        if ($code === '') {
            return back()->with('error', 'Please enter your order code.');
        }
        if (Order::query()->where('code', $code)->exists()) {
            return redirect()->route('orders.details', $code);
        }

        return back()
            ->withInput()
            ->with('error', "No order found with code \"{$code}\". Check the code and try again.");
    }
}
