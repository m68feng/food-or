<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin login · FoodHub</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍔</text></svg>">
    <link rel="stylesheet" href="{{ base_url('assets/css/style.css') }}">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="login-logo">🍔 FoodHub <small>admin</small></div>

        @if (flash('error'))
            <div class="alert alert-error">⚠️ {{ flash('error') }}</div>
        @endif
        @if (flash('success'))
            <div class="alert alert-success">✅ {{ flash('success') }}</div>
        @endif

        <form method="post" action="{{ base_url('admin/login') }}">
            {!! csrf_field() !!}
            <label class="field">
                <span>Username</span>
                <input type="text" name="username" required autofocus placeholder="admin">
            </label>
            <label class="field">
                <span>Password</span>
                <input type="password" name="password" required placeholder="••••••••">
            </label>
            <button type="submit" class="btn btn-primary btn-block">Log in</button>
        </form>

        <p class="muted small login-hint">Demo credentials: <code>admin</code> / <code>admin123</code></p>
        <a href="{{ base_url('') }}" class="login-back">← Back to the site</a>
    </div>
</body>
</html>
