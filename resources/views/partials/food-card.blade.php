<article class="food-card {{ $item->is_available ? '' : 'unavailable' }}">
    <div class="food-visual food-visual-{{ $item->category->slug }}">
        {!! food_visual($item->image, 'food-emoji') !!}
        @unless ($item->is_available)
            <span class="sold-out">Sold out</span>
        @endunless
    </div>

    <div class="food-body">
        <div class="food-meta">
            <span class="food-cat">{{ $item->category->icon }} {{ $item->category->name }}</span>
        </div>
        <h3 class="food-name">{{ $item->name }}</h3>
        <p class="food-desc">{{ $item->description }}</p>

        <div class="food-actions">
            <span class="food-price">{{ money($item->price) }}</span>

            @if ($item->is_available)
                <div class="qty-stepper">
                    <button type="button" class="qty-btn" data-qty-minus aria-label="Decrease quantity">−</button>
                    <input type="number" class="qty-input" value="1" min="1" max="20"
                           data-qty-for="{{ $item->id }}" aria-label="Quantity">
                    <button type="button" class="qty-btn" data-qty-plus aria-label="Increase quantity">+</button>
                </div>
                <button type="button" class="btn btn-primary btn-add" data-add-to-cart="{{ $item->id }}">
                    Add 🛒
                </button>
            @else
                <span class="btn btn-disabled">Unavailable</span>
            @endif
        </div>
    </div>
</article>
