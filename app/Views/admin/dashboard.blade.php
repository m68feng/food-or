@extends('layout.admin')

@section('title', 'Dashboard')
@section('nav-dashboard', 'active')

@section('content')
    <h1 class="page-title">Dashboard</h1>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-value">{{ $stats['total_orders'] }}</span>
            <span class="stat-label">Total orders</span>
        </div>
        <div class="stat-card stat-yellow">
            <span class="stat-value">{{ $stats['pending'] }}</span>
            <span class="stat-label">Pending</span>
        </div>
        <div class="stat-card stat-purple">
            <span class="stat-value">{{ $stats['active'] }}</span>
            <span class="stat-label">In progress</span>
        </div>
        <div class="stat-card stat-green">
            <span class="stat-value">{{ money($stats['revenue']) }}</span>
            <span class="stat-label">Revenue</span>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-head">
            <h3>Latest orders</h3>
            <a href="{{ base_url('admin/orders') }}" class="btn btn-ghost btn-sm">View all →</a>
        </div>

        @if (count($recent) === 0)
            <p class="muted">No orders yet. Share the site to get the first one! 🚀</p>
        @else
            <table class="table">
                <thead>
                    <tr><th>Code</th><th>Customer</th><th>Placed</th><th>Total</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($recent as $order)
                        <tr>
                            <td><a class="code-link" href="{{ base_url('admin/orders/' . $order['id']) }}">{{ $order['code'] }}</a></td>
                            <td>{{ $order['customer_name'] }}</td>
                            <td class="muted">{{ date('M j, H:i', strtotime($order['created_at'])) }}</td>
                            <td>{{ money($order['total']) }}</td>
                            <td><span class="badge {{ status_class($order['status']) }}">{{ status_label($order['status']) }}</span></td>
                            <td><a class="btn btn-ghost btn-sm" href="{{ base_url('admin/orders/' . $order['id']) }}">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
