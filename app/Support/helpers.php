<?php

/**
 * FoodHub helper functions used across controllers and Blade views.
 */

use Illuminate\Support\Str;

function money($amount): string
{
    return config('app.currency', '$') . number_format((float)$amount, 2);
}

/* ---------------------------------- Cart ---------------------------------- */

function cart(): array
{
    return session()->get('cart', []);
}

function cart_count(): int
{
    return array_sum(array_column(cart(), 'qty'));
}

function cart_subtotal(): float
{
    return round(array_reduce(cart(), fn ($sum, $line) => $sum + $line['price'] * $line['qty'], 0.0), 2);
}

function delivery_fee_for(float $subtotal): float
{
    if ($subtotal <= 0) {
        return 0.0;
    }
    return $subtotal >= (float)config('foodhub.free_delivery_over') ? 0.0 : (float)config('foodhub.delivery_fee');
}

function cart_totals(): array
{
    $subtotal = cart_subtotal();
    $deliveryFee = delivery_fee_for($subtotal);

    return [$subtotal, $deliveryFee, round($subtotal + $deliveryFee, 2)];
}

/* ------------------------------- Order status ----------------------------- */

function status_label(string $status): string
{
    return match ($status) {
        'pending'    => 'Pending',
        'preparing'  => 'Preparing',
        'on_the_way' => 'On the way',
        'delivered'  => 'Delivered',
        'cancelled'  => 'Cancelled',
        default      => ucfirst($status),
    };
}

function status_class(string $status): string
{
    return match ($status) {
        'pending'    => 'badge-yellow',
        'preparing'  => 'badge-blue',
        'on_the_way' => 'badge-purple',
        'delivered'  => 'badge-green',
        'cancelled'  => 'badge-red',
        default      => 'badge-gray',
    };
}

/** Render an emoji, or turn an http(s) path into an <img>. */
function food_visual(string $image, string $class = ''): string
{
    $image = trim($image);
    if (preg_match('#^(https?://|/)#i', $image)) {
        return '<img src="' . e($image) . '" alt="" class="' . $class . '">';
    }

    return '<span class="' . $class . '">' . e($image) . '</span>';
}
