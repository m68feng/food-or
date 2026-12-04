@extends('layout.admin')

@section('title', 'Order ' . $order['code'])
@section('nav-orders', 'active')

@section('content')
    <div class="details-head">
        <h1 class="page-title">Order {{ $order['code'] }}</h1>
        <span class="badge {{ status_class($order['status']) }}">{{ status_label($order['status']) }}</span>
    </div>
    <p class="muted">Placed on {{ date('M j, Y \a\t H:i', strtotime($order['created_at'])) }} ·
       Payment: {{ $order['payment_method'] === 'card' ? '💳 Card' : '💵 Cash on delivery' }}</p>

    <div class="admin-grid">
        <div class="admin-card">
            <h3>Items</h3>
            <table class="table">
                <thead><tr><th>Item</th><th>Unit price</th><th>Qty</th><th>Total</th></tr></thead>
                <tbody>
                    @foreach ($items as $line)
                        <tr>
                            <td>{{ $line['name'] }}</td>
                            <td>{{ money($line['price']) }}</td>
                            <td>× {{ $line['quantity'] }}</td>
                            <td>{{ money($line['price'] * $line['quantity']) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" class="muted">Subtotal / Delivery</td>
                        <td>{{ money($order['subtotal']) }} / {{ (float)$order['delivery_fee'] > 0 ? money($order['delivery_fee']) : 'FREE' }}</td>
                    </tr>
                    <tr class="table-total">
                        <td colspan="3"><strong>Total</strong></td>
                        <td><strong>{{ money($order['total']) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="admin-card">
            <h3>Customer</h3>
            <p><strong>{{ $order['customer_name'] }}</strong></p>
            <p>📞 {{ $order['phone'] }}<br>
               @if ($order['email'])✉️ {{ $order['email'] }}<br>@endif
               📍 {{ $order['address'] }}</p>
            @if ($order['notes'])
                <p class="muted">📝 {{ $order['notes'] }}</p>
            @endif

            <h3>Update status</h3>
            <form method="post" action="{{ base_url('admin/orders/' . $order['id'] . '/status') }}" class="status-form">
                {!! csrf_field() !!}
                <select name="status" class="input">
                    @foreach (config('order_statuses') as $s)
                        <option value="{{ $s }}" {{ $order['status'] === $s ? 'selected' : '' }}>{{ status_label($s) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
@endsection
