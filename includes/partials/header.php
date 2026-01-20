<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$about_pages = ['vision', 'roles', 'structure'];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | <?= e(SITE_SHORT) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/flatly/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/style.css')) ?>" rel="stylesheet">
    <?php if (in_array($page, $about_pages, true)): ?>
        <link href="<?= e(url('assets/css/about.css')) ?>" rel="stylesheet">
    <?php endif; ?>
</head>
<body>
<a class="visually-hidden-focusable" href="#main">Skip to content</a>

<header class="gov-masthead">
    <div class="container py-2">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <img class="gov-seal" src="<?= e(url('assets/img/talisay-seal.png')) ?>" alt="City of Talisay Seal" onerror="this.style.display='none'">
                <div>
                    <div class="gov-title"><?= e(OFFICE_NAME) ?></div>
                    <div class="gov-subtitle">
                        City of Talisay, Negros Occidental • <?= e(PARENT_OFFICE) ?> • <?= e(MAIN_DEPARTMENT) ?>
                    </div>
                </div>
            </div>
            <div class="gov-contact small">
                <div><i class="bi bi-geo-alt me-1"></i><?= e(OFFICE_ADDRESS) ?></div>
                <div class="d-flex gap-3 flex-wrap">
                    <span><i class="bi bi-telephone me-1"></i><?= e(CONTACT_NUMBER) ?></span>
                    <a href="mailto:<?= e(EMAIL_ADDRESS) ?>"><i class="bi bi-envelope me-1"></i><?= e(EMAIL_ADDRESS) ?></a>
                </div>
            </div>
        </div>
    </div>
</header>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(current_url_path('home')) ?>"><?= e(SITE_SHORT) ?></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="navMain" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link <?= $page === 'home' ? 'active' : '' ?>" href="<?= e(current_url_path('home')) ?>">Home</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= in_array($page, ['about','vision','roles','structure'], true) ? 'active' : '' ?>"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">About</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= e(current_url_path('about')) ?>">About ICTC</a></li>
                        <li><a class="dropdown-item" href="<?= e(current_url_path('vision')) ?>">Vision & Mission</a></li>
                        <li><a class="dropdown-item" href="<?= e(current_url_path('roles')) ?>">Roles & Responsibilities</a></li>
                        <li><a class="dropdown-item" href="<?= e(current_url_path('structure')) ?>">Organizational Structure</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= in_array($page, ['programs','internship','opportunities'], true) ? 'active' : '' ?>"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Programs</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= e(current_url_path('programs')) ?>">Programs & Services</a></li>
                        <li><a class="dropdown-item" href="<?= e(current_url_path('internship')) ?>">Internship Program</a></li>
                        <li><a class="dropdown-item" href="<?= e(current_url_path('opportunities')) ?>">Opportunities & Beneficiaries</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link <?= in_array($page, ['news','news_view'], true) ? 'active' : '' ?>" href="<?= e(current_url_path('news')) ?>">News</a></li>
                <li class="nav-item"><a class="nav-link <?= $page === 'contact' ? 'active' : '' ?>" href="<?= e(current_url_path('contact')) ?>">Contact</a></li>

                <li class="nav-item ms-lg-3">
                    <a class="btn btn-outline-light btn-sm" href="<?= e(current_url_path('programs')) ?>"><i class="bi bi-arrow-right-circle me-1"></i>Get Started</a>
                </li>

                <li class="nav-item dropdown ms-lg-2">
                    <a class="nav-link dropdown-toggle <?= str_starts_with($page, 'admin_') ? 'active' : '' ?>"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Admin</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= e(current_url_path('sitemap')) ?>">Site Map</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if (admin_is_logged_in()): ?>
                            <li><a class="dropdown-item" href="<?= e(current_url_path('admin_news')) ?>">Manage News</a></li>
                            <li><a class="dropdown-item" href="<?= e(current_url_path('admin_logout')) ?>">Logout</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="<?= e(current_url_path('admin_login')) ?>">Admin Login</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>