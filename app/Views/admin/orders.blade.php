@extends('layout.admin')

@section('title', 'Orders')
@section('nav-orders', 'active')

@section('content')
    <h1 class="page-title">Orders</h1>

    <div class="chips">
        <a href="{{ base_url('admin/orders') }}" class="chip {{ $status === '' ? 'chip-active' : '' }}">All</a>
        @foreach (config('order_statuses') as $s)
            <a href="{{ base_url('admin/orders?status=' . $s) }}"
               class="chip {{ $status === $s ? 'chip-active' : '' }}">{{ status_label($s) }}</a>
        @endforeach
    </div>

    <div class="admin-card">
        @if (count($orders) === 0)
            <p class="muted">No orders match this filter.</p>
        @else
            <table class="table">
                <thead>
                    <tr><th>Code</th><th>Customer</th><th>Phone</th><th>Placed</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><a class="code-link" href="{{ base_url('admin/orders/' . $order['id']) }}">{{ $order['code'] }}</a></td>
                            <td>{{ $order['customer_name'] }}</td>
                            <td class="muted">{{ $order['phone'] }}</td>
                            <td class="muted">{{ date('M j, H:i', strtotime($order['created_at'])) }}</td>
                            <td>{{ money($order['total']) }}</td>
                            <td>{{ $order['payment_method'] === 'card' ? '💳' : '💵' }}</td>
                            <td><span class="badge {{ status_class($order['status']) }}">{{ status_label($order['status']) }}</span></td>
                            <td><a class="btn btn-ghost btn-sm" href="{{ base_url('admin/orders/' . $order['id']) }}">Manage</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
