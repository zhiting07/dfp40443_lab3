<?php
namespace Dfp40443;

/** Papar teks dengan selamat (cegah XSS) */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

/** Komponen amaran guna semula */
function alert(string $message, string $type = 'danger'): string
{
    return '<div class="alert alert-' . e($type) . '">' . e($message) . '</div>';
}

/** Muatkan senarai pengguna */
function load_users(string $file): array
{
    if (!is_file($file)) {
        throw new \RuntimeException("Fail pengguna tiada: $file");
    }
    return require $file;
}