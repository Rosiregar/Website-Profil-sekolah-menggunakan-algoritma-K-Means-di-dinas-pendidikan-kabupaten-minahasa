<?php
declare(strict_types=1);

function base_url(string $path = ''): string
{
    $base = BASE_URL;
    if ($path !== '') {
        $base = rtrim($base, '/') . '/' . ltrim($path, '/');
    }
    return $base;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function check_csrf(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function current_segments(): array
{
    if (isset($_GET['url'])) {
        $clean = rtrim((string)$_GET['url'], '/');
        $clean = filter_var($clean, FILTER_SANITIZE_URL);
        $parts = explode('/', $clean);
        return array_values(array_filter($parts, fn($p) => $p !== ''));
    }
    return [];
}

function is_active_menu(string $controller): bool
{
    $segments = current_segments();
    $first = $segments[0] ?? 'Home';
    return strcasecmp($first, $controller) === 0;
}


