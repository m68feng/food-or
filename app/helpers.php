<?php
/**
 * Global helper functions used across controllers and Blade views.
 */

function config(string $key, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require __DIR__ . '/../config/config.php';
    }
    $parts = explode('.', $key);
    $value = $cfg;
    foreach ($parts as $p) {
        if (!is_array($value) || !array_key_exists($p, $value)) {
            return $default;
        }
        $value = $value[$p];
    }
    return $value;
}

/** Base URL of the app (works under subfolder and under a vhost root). */
function base_url(string $path = ''): string
{
    static $base = null;
    if ($base === null) {
        $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $base = rtrim($script, '/');
    }
    return $base . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

function money($amount): string
{
    return config('app.currency', '$') . number_format((float)$amount, 2);
}

/* ---------------------------------- Flash --------------------------------- */

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

function has_flash(string $key): bool
{
    return isset($_SESSION['_flash'][$key]);
}

/* --------------------------- Old form input ------------------------------- */

function keep_old(array $data): void
{
    $_SESSION['_old'] = array_map(fn($v) => (string)$v, $data);
}

function old(string $key, string $default = ''): string
{
    return htmlspecialchars($_SESSION['_old'][$key] ?? $default, ENT_QUOTES, 'UTF-8');
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

/* ---------------------------------- CSRF ---------------------------------- */

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
}

function verify_csrf(): void
{
    $sent = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (hash_equals(csrf_token(), (string)$sent)) {
        return;
    }
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
        http_response_code(419);
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'message' => 'Session expired — please refresh the page.']);
        exit;
    }
    flash('error', 'Your session expired. Please try again.');
    $back = $_SERVER['HTTP_REFERER'] ?? base_url('');
    header('Location: ' . $back);
    exit;
}

/* ---------------------------------- Auth ---------------------------------- */

function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function admin_name(): string
{
    return $_SESSION['admin_name'] ?? '';
}

/* ---------------------------------- Cart ---------------------------------- */

function cart_items(): array
{
    return $_SESSION['cart'] ?? [];
}

function cart_count(): int
{
    $count = 0;
    foreach (cart_items() as $line) {
        $count += (int)$line['qty'];
    }
    return $count;
}

function cart_subtotal(): float
{
    $sum = 0.0;
    foreach (cart_items() as $line) {
        $sum += $line['price'] * $line['qty'];
    }
    return round($sum, 2);
}

function delivery_fee_for(float $subtotal): float
{
    if ($subtotal <= 0) {
        return 0.0;
    }
    return $subtotal >= (float)config('free_delivery_over') ? 0.0 : (float)config('delivery_fee');
}

/* ------------------------------- Order status ----------------------------- */

function status_label(string $status): string
{
    $map = [
        'pending'    => 'Pending',
        'preparing'  => 'Preparing',
        'on_the_way' => 'On the way',
        'delivered'  => 'Delivered',
        'cancelled'  => 'Cancelled',
    ];
    return $map[$status] ?? ucfirst($status);
}

function status_class(string $status): string
{
    $map = [
        'pending'    => 'badge-yellow',
        'preparing'  => 'badge-blue',
        'on_the_way' => 'badge-purple',
        'delivered'  => 'badge-green',
        'cancelled'  => 'badge-red',
    ];
    return $map[$status] ?? 'badge-gray';
}

/** Render an emoji or turn an http(s) path into an <img>. */
function food_visual(string $image, string $class = ''): string
{
    $image = trim($image);
    if (preg_match('#^(https?://|/)#i', $image)) {
        return '<img src="' . htmlspecialchars($image, ENT_QUOTES, 'UTF-8') . '" alt="" class="' . $class . '">';
    }
    return '<span class="' . $class . '">' . htmlspecialchars($image, ENT_QUOTES, 'UTF-8') . '</span>';
}
