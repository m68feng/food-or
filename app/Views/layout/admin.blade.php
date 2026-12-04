<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · FoodHub</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍔</text></svg>">
    <link rel="stylesheet" href="{{ base_url('assets/css/style.css') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="brand brand-light" href="{{ base_url('admin') }}">🍔 Food<span class="brand-accent">Hub</span></a>
            <p class="sidebar-sub">Admin panel</p>

            <nav class="side-nav">
                <a href="{{ base_url('admin') }}" class="side-link @yield('nav-dashboard')">📊 Dashboard</a>
                <a href="{{ base_url('admin/orders') }}" class="side-link @yield('nav-orders')">📦 Orders</a>
                <a href="{{ base_url('admin/items') }}" class="side-link @yield('nav-items')">🍕 Menu items</a>
                <a href="{{ base_url('admin/categories') }}" class="side-link @yield('nav-categories')">🗂️ Categories</a>
                <a href="{{ base_url('') }}" class="side-link">🌐 View site</a>
                <a href="{{ base_url('admin/logout') }}" class="side-link side-danger">🚪 Log out</a>
            </nav>

            <div class="sidebar-user">
                Signed in as <strong>{{ admin_name() }}</strong>
            </div>
        </aside>

        <div class="admin-main">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
    <div id="toast" class="toast" aria-live="polite"></div>
    <script src="{{ base_url('assets/js/app.js') }}"></script>
</body>
</html>
