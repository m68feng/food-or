@extends('layout.app')

@section('title', 'Your cart')

@section('content')
    <h1 class="page-title">🛒 Your cart</h1>

    @if (count($cart) === 0)
        <div class="empty-state">
            <div class="empty-emoji">🍽️</div>
            <h3>Your cart is empty</h3>
            <p>Add some delicious items from the menu to get started.</p>
            <a href="{{ base_url('') }}" class="btn btn-primary">Browse the menu</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="cart-lines">
                @foreach ($cart as $line)
                    <div class="cart-line">
                        <div class="food-visual food-visual-sm">{!! food_visual($line['image'], 'food-emoji') !!}</div>
                        <div class="cart-line-info">
                            <strong>{{ $line['name'] }}</strong>
                            <span class="muted">{{ money($line['price']) }} each</span>
                        </div>
                        <form method="post" action="{{ base_url('cart/update') }}" class="cart-line-qty">
                            {!! csrf_field() !!}
                            <input type="hidden" name="item_id" value="{{ $line['id'] }}">
                            <div class="qty-stepper">
                                <button type="button" class="qty-btn" data-qty-minus aria-label="Decrease">−</button>
                                <input type="number" class="qty-input" name="qty" value="{{ $line['qty'] }}"
                                       min="0" max="50" data-qty-for="{{ $line['id'] }}" aria-label="Quantity">
                                <button type="button" class="qty-btn" data-qty-plus aria-label="Increase">+</button>
                            </div>
                            <button type="submit" class="qty-save">Save</button>
                        </form>
                        <form method="post" action="{{ base_url('cart/remove') }}">
                            {!! csrf_field() !!}
                            <input type="hidden" name="item_id" value="{{ $line['id'] }}">
                            <button type="submit" class="icon-btn" title="Remove item" aria-label="Remove item">🗑️</button>
                        </form>
                        <strong class="cart-line-total">{{ money($line['price'] * $line['qty']) }}</strong>
                    </div>
                @endforeach

                <form method="post" action="{{ base_url('cart/clear') }}" class="cart-clear">
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-ghost btn-sm">Clear cart</button>
                    <a href="{{ base_url('') }}" class="btn btn-ghost btn-sm">← Continue shopping</a>
                </form>
            </div>

            <aside class="summary-card">
                <h3>Order summary</h3>
                <div class="summary-row"><span>Subtotal</span><span>{{ money($subtotal) }}</span></div>
                <div class="summary-row">
                    <span>Delivery</span>
                    <span>{{ $deliveryFee > 0 ? money($deliveryFee) : 'FREE 🎉' }}</span>
                </div>
                @if ($deliveryFee > 0)
                    <p class="muted small">Spend {{ money(config('free_delivery_over')) }} for free delivery.</p>
                @endif
                <div class="summary-row summary-total"><span>Total</span><span>{{ money($total) }}</span></div>
                <a href="{{ base_url('checkout') }}" class="btn btn-primary btn-lg btn-block">Checkout →</a>
            </aside>
        </div>
    @endif
@endsection
