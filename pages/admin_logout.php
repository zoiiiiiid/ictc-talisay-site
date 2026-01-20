<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

unset($_SESSION['admin_auth']);
session_regenerate_id(true);

header('Location: ' . current_url_path('home'));
exit;