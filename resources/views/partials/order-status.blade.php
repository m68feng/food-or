@php
    $steps = ['pending', 'preparing', 'on_the_way', 'delivered'];
    $currentIndex = array_search($status, $steps, true);
    $cancelled = $status === 'cancelled';
@endphp

<div class="timeline {{ $cancelled ? 'timeline-cancelled' : '' }}">
    @if ($cancelled)
        <div class="timeline-cancel">❌ This order was cancelled.</div>
    @else
        @foreach ($steps as $i => $step)
            <div class="timeline-step {{ $currentIndex !== false && $i <= $currentIndex ? 'done' : '' }}">
                <span class="timeline-dot"></span>
                <span class="timeline-label">{{ status_label($step) }}</span>
            </div>
        @endforeach
    @endif
</div>
