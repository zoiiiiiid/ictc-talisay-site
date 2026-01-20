<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (admin_is_logged_in()) {
    header('Location: ' . current_url_path('admin_news'));
    exit;
}

$next = (string)($_GET['next'] ?? 'admin_news');
$errors = [];
$user = (string)($_POST['user'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (admin_rate_limited()) {
        $errors[] = 'Too many attempts. Please try again in a few minutes.';
    } elseif (!csrf_verify($_POST['csrf'] ?? null)) {
        $errors[] = 'Security check failed. Please refresh and try again.';
    } else {
        $pass = (string)($_POST['pass'] ?? '');
        if (admin_try_login($user, $pass)) {
            session_regenerate_id(true);
            $_SESSION['admin_auth'] = true;
            admin_clear_failed_attempts();
            header('Location: ' . current_url_path($next));
            exit;
        }
        admin_register_failed_attempt();
        $errors[] = 'Invalid credentials.';
    }
}
?>
<main id="main" class="container py-5" style="max-width: 720px;">
    <h1 class="h3 fw-bold mb-3">Admin Login</h1>
    <p class="text-muted mb-4">Sign in to manage News & Updates.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= e(current_url_path('admin_login')) ?>&next=<?= e(rawurlencode($next)) ?>" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                <div class="mb-3">
                    <label class="form-label" for="user">Username</label>
                    <input class="form-control" id="user" name="user" value="<?= e($user) ?>" autocomplete="username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="pass">Password</label>
                    <input class="form-control" id="pass" name="pass" type="password" autocomplete="current-password" required>
                </div>

                <button class="btn btn-primary" type="submit">Login</button>

                <div class="alert alert-warning mt-3 mb-0 small">
                    If login never works, set a real password hash in <code>includes/config.php</code> (ADMIN_PASS_HASH).
                </div>
            </form>
        </div>
    </div>
</main>