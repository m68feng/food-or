<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · {{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍔</text></svg>">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="brand brand-light" href="{{ route('admin.dashboard') }}">🍔 Food<span class="brand-accent">Hub</span></a>
            <p class="sidebar-sub">Admin panel</p>

            <nav class="side-nav">
                <a href="{{ route('admin.dashboard') }}" class="side-link @yield('nav-dashboard')">📊 Dashboard</a>
                <a href="{{ route('admin.orders') }}" class="side-link @yield('nav-orders')">📦 Orders</a>
                <a href="{{ route('admin.items') }}" class="side-link @yield('nav-items')">🍕 Menu items</a>
                <a href="{{ route('admin.categories') }}" class="side-link @yield('nav-categories')">🗂️ Categories</a>
                <a href="{{ route('home') }}" class="side-link">🌐 View site</a>
                <a href="{{ route('admin.logout') }}" class="side-link side-danger">🚪 Log out</a>
            </nav>

            <div class="sidebar-user">
                Signed in as <strong>{{ session('admin_name') }}</strong>
            </div>
        </aside>

        <div class="admin-main">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
    <div id="toast" class="toast" aria-live="polite"></div>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
