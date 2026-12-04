@extends('layout.app')

@section('title', 'Track your order')

@section('content')
    <div class="track-card">
        <div class="track-emoji">🛵</div>
        <h1>Track your order</h1>
        <p class="muted">Enter the order code from your confirmation page (e.g. <code>ORD-3FA2C1</code>).</p>

        <form method="post" action="{{ route('track.submit') }}" class="track-form">
            @csrf
            <input type="text" name="code" placeholder="ORD-XXXXXX" required
                   value="{{ old('code') }}" aria-label="Order code" class="track-input">
            <button type="submit" class="btn btn-primary btn-lg">Track it</button>
        </form>
    </div>
@endsection
