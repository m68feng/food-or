@extends('layout.app')

@section('title', 'Menu')

@section('content')
    <section class="hero">
        <div class="hero-text">
            <h1>Hungry? We're <span class="accent">already cooking.</span> 🔥</h1>
            <p>Fresh pizza, smash burgers, noodles and more — delivered hot to your door. Free delivery over {{ money(config('free_delivery_over')) }}.</p>
            <a href="#menu" class="btn btn-primary btn-lg">Browse the menu ↓</a>
        </div>
        <div class="hero-emoji" aria-hidden="true">🍕🍔🍜🍰🥤</div>
    </section>

    <section id="menu" class="menu-section">
        <div class="menu-toolbar">
            <h2>Our menu</h2>
            <form class="search-form" method="get" action="{{ base_url('') }}">
                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                <input type="search" name="q" value="{{ $q }}" placeholder="Search food…" aria-label="Search food">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <div class="chips">
            <a href="{{ base_url($q !== '' ? '?q=' . urlencode($q) : '') }}"
               class="chip {{ $activeCategory === '' ? 'chip-active' : '' }}">🍽️ All</a>
            @foreach ($categories as $category)
                <a href="{{ base_url('?category=' . $category['slug'] . ($q !== '' ? '&q=' . urlencode($q) : '')) }}"
                   class="chip {{ $activeCategory === $category['slug'] ? 'chip-active' : '' }}">
                    {{ $category['icon'] }} {{ $category['name'] }}
                </a>
            @endforeach
        </div>

        @if (count($items) === 0)
            <div class="empty-state">
                <div class="empty-emoji">🔍🥲</div>
                <h3>Nothing found</h3>
                <p>No dishes match your search. Try a different keyword or category.</p>
                <a href="{{ base_url('') }}" class="btn btn-primary">Show everything</a>
            </div>
        @else
            <div class="food-grid">
                @foreach ($items as $item)
                    @include('partials.food-card', ['item' => $item])
                @endforeach
            </div>
        @endif
    </section>
@endsection
