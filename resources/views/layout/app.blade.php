<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FoodHub') · {{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍔</text></svg>">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    @include('partials.nav')
    @include('partials.flash')

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <p><strong>{{ config('app.name') }}</strong> — order food, track it live. 🍔</p>
            <p class="muted">Hotline: +1 (555) 010-2020 · Free delivery on orders over {{ money(config('foodhub.free_delivery_over')) }}</p>
        </div>
    </footer>

    <div id="toast" class="toast" aria-live="polite"></div>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
