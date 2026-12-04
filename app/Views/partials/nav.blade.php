<nav class="nav">
    <div class="container nav-inner">
        <a class="brand" href="{{ base_url('') }}">🍔 <span>Food<span class="brand-accent">Hub</span></span></a>

        <div class="nav-links">
            <a href="{{ base_url('') }}" class="nav-link">Menu</a>
            <a href="{{ base_url('track') }}" class="nav-link">Track order</a>
            @if (is_admin())
                <a href="{{ base_url('admin') }}" class="nav-link">Admin</a>
            @endif
        </div>

        <a href="{{ base_url('cart') }}" class="cart-btn" id="cart-button">
            🛒 Cart
            <span class="cart-count {{ cart_count() === 0 ? 'empty' : '' }}" data-cart-count>{{ cart_count() }}</span>
        </a>
    </div>
</nav>
