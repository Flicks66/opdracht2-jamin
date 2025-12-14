<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/controllers/leveranciercontroller.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$method = $_SERVER['REQUEST_METHOD'];

$controller = new LeverancierController();

// change this if your folder name is not "jamin"
$base = '/jamin/public';

// home
if ($path === $base || $path === $base . '/' || $path === '/') {
    echo '<h1>Jamin</h1>';
    echo '<a href="' . $base . '/leveranciers">overzicht leveranciers</a>';
    exit;
}

// wireframe-01
if ($path === $base . '/leveranciers' && $method === 'GET') {
    $controller->index($base);
    exit;
}

// wireframe-02/03
if (preg_match('#^' . preg_quote($base, '#') . '/leveranciers/(\d+)/producten$#', $path, $m) && $method === 'GET') {
    $controller->producten((int)$m[1], $base);
    exit;
}

// wireframe-04 (form)
if (preg_match('#^' . preg_quote($base, '#') . '/leveranciers/(\d+)/producten/(\d+)/levering$#', $path, $m) && $method === 'GET') {
    $controller->leveringform((int)$m[1], (int)$m[2], $base);
    exit;
}

// wireframe-04 (save)
if (preg_match('#^' . preg_quote($base, '#') . '/leveranciers/(\d+)/producten/(\d+)/levering$#', $path, $m) && $method === 'POST') {
    $controller->leveringopslaan((int)$m[1], (int)$m[2], $base);
    exit;
}

http_response_code(404);
echo "404 - not found";
