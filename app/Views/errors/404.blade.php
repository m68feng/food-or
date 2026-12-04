@extends('layout.app')

@section('title', 'Page not found')

@section('content')
    <div class="empty-state">
        <div class="empty-emoji">🍽️💨</div>
        <h3>404 — this dish is off the menu</h3>
        <p>The page you are looking for doesn't exist or was moved.</p>
        <a href="{{ base_url('') }}" class="btn btn-primary">Back to the menu</a>
    </div>
@endsection
