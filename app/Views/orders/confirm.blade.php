@extends('layout.app')

@section('title', 'Order confirmed')

@section('content')
    <div class="confirm-hero">
        <div class="confirm-emoji">🎉</div>
        <h1>Order confirmed!</h1>
        <p>Your food is being prepared. Keep your order code to track it:</p>
        <div class="order-code">{{ $order['code'] }}</div>
        <p class="muted">Estimated delivery: 30–45 minutes to<br><strong>{{ $order['address'] }}</strong></p>
    </div>

    <div class="cart-layout">
        <div class="cart-lines">
            <h3 class="section-title">Order summary</h3>
            @foreach ($items as $line)
                <div class="cart-line">
                    <div class="cart-line-info">
                        <strong>{{ $line['quantity'] }} × {{ $line['name'] }}</strong>
                        <span class="muted">{{ money($line['price']) }} each</span>
                    </div>
                    <strong>{{ money($line['price'] * $line['quantity']) }}</strong>
                </div>
            @endforeach

            <div class="summary-row"><span>Subtotal</span><span>{{ money($order['subtotal']) }}</span></div>
            <div class="summary-row"><span>Delivery</span><span>{{ (float)$order['delivery_fee'] > 0 ? money($order['delivery_fee']) : 'FREE 🎉' }}</span></div>
            <div class="summary-row summary-total"><span>Total</span><span>{{ money($order['total']) }}</span></div>
        </div>

        <aside class="summary-card">
            <h3>Details</h3>
            <p><strong>{{ $order['customer_name'] }}</strong><br>{{ $order['phone'] }}</p>
            <p class="muted">Payment: {{ $order['payment_method'] === 'card' ? '💳 Card' : '💵 Cash on delivery' }}</p>
            @if ($order['notes'])
                <p class="muted">📝 {{ $order['notes'] }}</p>
            @endif
            <a href="{{ base_url('order/' . $order['code']) }}" class="btn btn-primary btn-block">Track this order</a>
            <a href="{{ base_url('') }}" class="btn btn-ghost btn-block">Back to menu</a>
        </aside>
    </div>
@endsection
