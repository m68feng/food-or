@extends('layout.app')

@section('title', 'Checkout')

@section('content')
    <h1 class="page-title">💳 Checkout</h1>

    <div class="checkout-layout">
        <form method="post" action="{{ base_url('checkout') }}" class="card-form" id="checkout-form">
            {!! csrf_field() !!}

            <h3>Contact & delivery</h3>
            <div class="form-grid">
                <label class="field">
                    <span>Full name *</span>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Alex Smith">
                </label>
                <label class="field">
                    <span>Phone *</span>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+1 555 010 2020">
                </label>
                <label class="field field-wide">
                    <span>Email <em class="muted">(optional — for the receipt)</em></span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">
                </label>
                <label class="field field-wide">
                    <span>Delivery address *</span>
                    <input type="text" name="address" value="{{ old('address') }}" required placeholder="Street, number, city">
                </label>
                <label class="field field-wide">
                    <span>Notes for the courier</span>
                    <textarea name="notes" rows="2" placeholder="Ring the bell twice, gate code…">{{ old('notes') }}</textarea>
                </label>
            </div>

            <h3>Payment method</h3>
            <div class="payment-options">
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }} data-payment>
                    <span class="payment-box">💵 <strong>Cash on delivery</strong><small>Pay when your food arrives</small></span>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="card" {{ old('payment_method') === 'card' ? 'checked' : '' }} data-payment>
                    <span class="payment-box">💳 <strong>Card</strong><small>Visa · Mastercard · Amex</small></span>
                </label>
            </div>

            <div class="card-fields {{ old('payment_method') === 'card' ? '' : 'hidden' }}" id="card-fields">
                <div class="form-grid">
                    <label class="field field-wide">
                        <span>Card number</span>
                        <input type="text" name="card_number" inputmode="numeric" autocomplete="cc-number"
                               placeholder="4242 4242 4242 4242" maxlength="23">
                    </label>
                    <label class="field">
                        <span>Expiry (MM/YY)</span>
                        <input type="text" name="card_expiry" placeholder="12/28" maxlength="5">
                    </label>
                    <label class="field">
                        <span>CVV</span>
                        <input type="password" name="card_cvv" inputmode="numeric" placeholder="123" maxlength="4">
                    </label>
                </div>
                <p class="muted small">🔒 Demo checkout — card data is validated but never stored.</p>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">Place order · {{ money($total) }}</button>
        </form>

        <aside class="summary-card">
            <h3>Your order</h3>
            @foreach ($cart as $line)
                <div class="summary-row">
                    <span>{{ $line['qty'] }} × {{ $line['name'] }}</span>
                    <span>{{ money($line['price'] * $line['qty']) }}</span>
                </div>
            @endforeach
            <hr class="divider">
            <div class="summary-row"><span>Subtotal</span><span>{{ money($subtotal) }}</span></div>
            <div class="summary-row">
                <span>Delivery</span>
                <span>{{ $deliveryFee > 0 ? money($deliveryFee) : 'FREE 🎉' }}</span>
            </div>
            <div class="summary-row summary-total"><span>Total</span><span>{{ money($total) }}</span></div>
        </aside>
    </div>
@endsection
