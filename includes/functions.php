<?php
declare(strict_types=1);

function config(?string $key = null): mixed
{
    static $config;
    if ($config === null) {
        $config = require dirname(__DIR__) . '/config.php';
        date_default_timezone_set($config['timezone'] ?? 'UTC');
    }

    return $key === null ? $config : ($config[$key] ?? null);
}

function site_url(string $path = ''): string
{
    $base = rtrim((string) config('base_path'), '/');
    $path = '/' . ltrim($path, '/');
    return ($base === '' ? '' : $base) . ($path === '/' ? '/' : $path);
}

function asset_url(string $path): string
{
    return site_url('assets/' . ltrim($path, '/'));
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function icon(string $name, string $class = 'icon'): string
{
    return '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"><use href="#icon-' . e($name) . '"></use></svg>';
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function format_date(string $date, string $format = 'M j, Y'): string
{
    $timestamp = strtotime($date);
    return $timestamp ? date($format, $timestamp) : $date;
}
