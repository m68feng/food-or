<nav class="nav">
    <div class="container nav-inner">
        <a class="brand" href="{{ route('home') }}">🍔 <span>Food<span class="brand-accent">Hub</span></span></a>

        <div class="nav-links">
            <a href="{{ route('home') }}" class="nav-link">Menu</a>
            <a href="{{ route('track') }}" class="nav-link">Track order</a>
            @if (session('admin_id'))
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin</a>
            @endif
        </div>

        <a href="{{ route('cart.index') }}" class="cart-btn" id="cart-button">
            🛒 Cart
            <span class="cart-count {{ cart_count() === 0 ? 'empty' : '' }}" data-cart-count>{{ cart_count() }}</span>
        </a>
    </div>
</nav>
