<div class="container flash-wrap">
    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">⚠️ {{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">⚠️ {{ $errors->first() }}</div>
    @endif
</div>
