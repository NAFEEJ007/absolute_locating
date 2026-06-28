<?php
// Simplistic Front Controller 

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/' || $uri === '/index.php') {
    require __DIR__ . '/app/Controllers/HomeController.php';
    (new HomeController())->index();
} elseif ($uri === '/contact') {
    require __DIR__ . '/app/Controllers/ContactController.php';
    (new ContactController())->index();
} elseif ($uri === '/about') {
    require __DIR__ . '/app/Controllers/AboutController.php';
    (new AboutController())->index();
} else {
    // For now, load a generic 404 in layout
    ob_start();
    echo "<div class='container py-5 text-center'><h1>404 - Page Not Found</h1><p>Not built yet.</p></div>";
    $content = ob_get_clean();
    require __DIR__ . '/app/Views/layout.php';
}
