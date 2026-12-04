@php
    $successMsg = flash('success');
    $errorMsg = flash('error');
@endphp

@if ($successMsg || $errorMsg)
    <div class="container flash-wrap">
        @if ($successMsg)
            <div class="alert alert-success">✅ {{ $successMsg }}</div>
        @endif
        @if ($errorMsg)
            <div class="alert alert-error">⚠️ {{ $errorMsg }}</div>
        @endif
    </div>
@endif
