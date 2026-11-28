<?php

declare(strict_types=1);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if (!is_string($path)) {
    $path = '/';
}

header('Content-Type: text/plain; charset=utf-8');
echo $method . ' ' . $path . PHP_EOL;
