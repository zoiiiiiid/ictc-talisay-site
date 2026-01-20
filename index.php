<?php
declare(strict_types=1);

ob_start();

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/functions.php';

$page = strtolower(trim((string)($_GET['page'] ?? 'home')));

$routes = [
    'home' => 'Home',
    'about' => 'About ICTC',
    'vision' => 'Vision, Mission & Core Mandate',
    'roles' => 'Roles & Responsibilities',
    'programs' => 'Programs & Services',
    'structure' => 'Organizational Structure',
    'internship' => 'Internship Program',
    'opportunities' => 'Opportunities & Beneficiaries',
    'news' => 'News & Updates',
    'news_view' => 'News Article',
    'contact' => 'Contact Us',
    'sitemap' => 'Site Map',

    'admin_login' => 'Admin Login',
    'admin_news' => 'Manage News',
    'admin_logout' => 'Admin Logout',
];

$nav_routes = [
    'home' => 'Home',
    'about' => 'About',
    'programs' => 'Programs',
    'news' => 'News',
    'contact' => 'Contact',
];

if (!isset($routes[$page])) {
    http_response_code(404);
    $page = 'sitemap';
}

$page_title = $routes[$page];
$view_path = __DIR__ . '/pages/' . $page . '.php';
$nav_items = $nav_routes;

include __DIR__ . '/includes/partials/header.php';

if (is_file($view_path)) {
    include $view_path;
} else {
    echo '<main id="main" class="container py-5"><h1>Missing page view.</h1></main>';
}

include __DIR__ . '/includes/partials/footer.php';

ob_end_flush();