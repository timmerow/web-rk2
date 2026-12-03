<?php

session_name('TEASHOP');
session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

function db(): PDO
{
    static $db;
    if ($db === null) {
        $config = __DIR__ . '/database.local.php';
        $path = is_file($config) ? require $config : dirname(__DIR__) . '/data/shop.sqlite';
        if (!is_file($path)) {
            http_response_code(503);
            exit('База данных магазина пока недоступна.');
        }
        $db = new PDO('sqlite:' . $path);
        $db->exec('PRAGMA foreign_keys = ON');
        $db->exec('PRAGMA busy_timeout = 5000');
    }
    return $db;
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfField(): void
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function productPhoto(array $product): void
{
    echo '<span class="tea-photo ' . e($product['photo']) . '" role="img" aria-label="'
        . e($product['name']) . ' — сухие листья и настой"></span>';
}

function price(int $value): string
{
    return number_format($value, 0, ',', ' ') . ' ₽';
}
