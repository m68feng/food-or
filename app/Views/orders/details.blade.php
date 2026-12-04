@extends('layout.app')

@section('title', 'Order ' . $order['code'])

@section('content')
    <div class="details-head">
        <h1 class="page-title">📦 Order {{ $order['code'] }}</h1>
        <span class="badge {{ status_class($order['status']) }}">{{ status_label($order['status']) }}</span>
    </div>
    <p class="muted">Placed on {{ date('M j, Y \a\t H:i', strtotime($order['created_at'])) }}</p>

    @include('partials.order-status', ['status' => $order['status']])

    <div class="cart-layout">
        <div class="cart-lines">
            <h3 class="section-title">Items</h3>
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
            <h3>Delivery details</h3>
            <p><strong>{{ $order['customer_name'] }}</strong><br>{{ $order['phone'] }}<br>{{ $order['address'] }}</p>
            @if ($order['email'])
                <p class="muted">{{ $order['email'] }}</p>
            @endif
            <p class="muted">Payment: {{ $order['payment_method'] === 'card' ? '💳 Card' : '💵 Cash on delivery' }}</p>
            @if ($order['notes'])
                <p class="muted">📝 {{ $order['notes'] }}</p>
            @endif
            <a href="{{ base_url('track') }}" class="btn btn-ghost btn-block">Track another order</a>
        </aside>
    </div>
@endsection
