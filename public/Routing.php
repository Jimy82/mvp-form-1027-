<?php
function handleRoute(string $route)
{
    $route = trim($route, '/');
    $pagesDir = __DIR__ . '/../src/pages/';

    switch ($route) {
        case '':
        case 'home':
        case 'contacto':
            break;

        case 'about':
            include $pagesDir . 'about.php';
            break;

        case 'process':
            include __DIR__ . '/process.php';
            header('Location: index.php?route=gracias');
            exit;
            break;

        case 'gracias':
            include $pagesDir . 'gracias.php';
            break;

        default:
            http_response_code(404);
            echo "<h1>404 - Página no encontrada</h1>";
            break;
    }
}
