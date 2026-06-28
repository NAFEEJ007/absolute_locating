<?php
// API endpoint for frontend client-side router fetching fragments

$page = $_GET['page'] ?? '/';

if ($page === '/') {
    require __DIR__ . '/app/Controllers/HomeController.php';
    (new HomeController())->renderPartial();
} elseif ($page === '/contact') {
    require __DIR__ . '/app/Controllers/ContactController.php';
    (new ContactController())->renderPartial();
} elseif ($page === '/about') {
    require __DIR__ . '/app/Controllers/AboutController.php';
    (new AboutController())->renderPartial();
} else {
    echo "<div class='container py-5 text-center'><h1>404 - Page Not Found</h1><p>Content for " . htmlspecialchars($page) . " not implemented.</p></div>";
}
