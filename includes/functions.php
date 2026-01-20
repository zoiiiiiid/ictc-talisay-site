<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Base path of the app (works for /PUBLIC_HTML and for domain-root deployment).
 */
function app_base_path(): string
{
    $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    $dir = str_replace('\\', '/', dirname($script));
    $dir = $dir === '/' ? '' : rtrim($dir, '/');
    return $dir;
}

function url(string $relative): string
{
    $relative = ltrim($relative, '/');
    $base = app_base_path();
    return ($base !== '' ? $base . '/' : '') . $relative;
}

function current_url_path(string $page): string
{
    return 'index.php?page=' . rawurlencode($page);
}

function url_for_news(string $id, string $slug): string
{
    return current_url_path('news_view') . '&id=' . rawurlencode($id) . '&slug=' . rawurlencode($slug);
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return (string)$_SESSION['csrf_token'];
}

function csrf_verify(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $session = (string)($_SESSION['csrf_token'] ?? '');
    return is_string($token) && $token !== '' && hash_equals($session, $token);
}

// ---- Admin
function admin_is_logged_in(): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return (bool)($_SESSION['admin_auth'] ?? false);
}

function require_admin(): void
{
    if (!admin_is_logged_in()) {
        header('Location: ' . current_url_path('admin_login') . '&next=' . rawurlencode((string)($_GET['page'] ?? 'admin_news')));
        exit;
    }
}

function admin_try_login(string $user, string $pass): bool
{
    return trim($user) === ADMIN_USER && password_verify($pass, ADMIN_PASS_HASH);
}

function admin_rate_limited(): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return time() < (int)($_SESSION['admin_lock_until'] ?? 0);
}

function admin_register_failed_attempt(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $fails = (int)($_SESSION['admin_fails'] ?? 0) + 1;
    $_SESSION['admin_fails'] = $fails;

    if ($fails >= 8) {
        $_SESSION['admin_lock_until'] = time() + 300;
        $_SESSION['admin_fails'] = 0;
    }
}

function admin_clear_failed_attempts(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    unset($_SESSION['admin_fails'], $_SESSION['admin_lock_until']);
}

// ---- Helpers
function ensure_dir(string $path): bool
{
    return is_dir($path) || @mkdir($path, 0775, true);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^\p{L}\p{N}\s-]+/u', '', $text) ?? '';
    $text = preg_replace('/[\s-]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'news';
}

function sanitize_html(string $html): string
{
    $html = trim($html);
    if ($html === '') return '';

    $allowed = '<p><br><strong><b><em><i><ul><ol><li><h2><h3><h4><blockquote><a>';
    $clean = strip_tags($html, $allowed);

    $clean = preg_replace_callback('/<a\s+[^>]*href\s*=\s*("|\')([^"\']+)\1[^>]*>/i', static function (array $m): string {
        $href = trim($m[2]);
        $href = preg_replace('/[\x00-\x1F\x7F]/u', '', $href) ?? '';
        if (!preg_match('#^https?://#i', $href)) $href = '#';
        return '<a href="' . e($href) . '" target="_blank" rel="noopener noreferrer">';
    }, $clean) ?? $clean;

    return $clean;
}

/**
 * Fix legacy saved paths:
 * - public_html/uploads/news/x.jpg
 * - public_html\uploads\news\x.jpg
 * - /uploads/news/x.jpg
 *
 * Always normalize to: uploads/news/x.jpg
 */
function normalize_image_path(string $image): string
{
    $image = trim(str_replace('\\', '/', $image));
    if ($image === '') return '';

    if (preg_match('#^https?://#i', $image)) return $image;

    $image = ltrim($image, '/');

    if (str_starts_with($image, 'public_html/')) {
        $image = substr($image, strlen('public_html/'));
    }

    if (str_contains($image, '..')) return '';

    return $image;
}

function normalize_news_item(array $row): ?array
{
    $id = trim((string)($row['id'] ?? ''));
    $title = trim((string)($row['title'] ?? ''));
    $date = trim((string)($row['date'] ?? ''));
    $category = trim((string)($row['category'] ?? 'Update'));
    $summary = trim((string)($row['summary'] ?? ''));
    $content = (string)($row['content'] ?? '');
    $image = normalize_image_path((string)($row['image'] ?? ''));
    $external_url = trim((string)($row['external_url'] ?? ''));
    $source = trim((string)($row['source'] ?? 'local'));
    $slug = trim((string)($row['slug'] ?? ''));

    if ($title === '' || $date === '') return null;
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return null;

    if ($id === '') $id = bin2hex(random_bytes(8));
    if ($slug === '') $slug = slugify($title);

    return [
        'id' => $id,
        'title' => $title,
        'date' => $date,
        'category' => $category !== '' ? $category : 'Update',
        'summary' => $summary,
        'content' => sanitize_html($content),
        'image' => $image,
        'external_url' => $external_url,
        'source' => $source !== '' ? $source : 'local',
        'slug' => $slug,
    ];
}

function load_local_news(): array
{
    if (!is_file(NEWS_JSON_PATH)) return [];
    $raw = file_get_contents(NEWS_JSON_PATH);
    if ($raw === false) return [];
    $data = json_decode($raw, true);
    if (!is_array($data)) return [];

    $items = [];
    foreach ($data as $row) {
        if (!is_array($row)) continue;
        $it = normalize_news_item($row);
        if ($it) $items[] = $it;
    }

    usort($items, static fn(array $a, array $b): int => strcmp($b['date'], $a['date']) ?: strcmp($b['title'], $a['title']));
    return $items;
}

function save_local_news(array $items): bool
{
    $out = [];
    $seen = [];

    foreach ($items as $row) {
        if (!is_array($row)) continue;
        $it = normalize_news_item($row);
        if (!$it) continue;
        if (isset($seen[$it['id']])) continue;
        $seen[$it['id']] = true;
        $out[] = $it;
    }

    usort($out, static fn(array $a, array $b): int => strcmp($b['date'], $a['date']) ?: strcmp($b['title'], $a['title']));

    ensure_dir(dirname(NEWS_JSON_PATH));
    $json = json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    if ($json === false) return false;

    return file_put_contents(NEWS_JSON_PATH, $json . PHP_EOL, LOCK_EX) !== false;
}

function find_news_index(array $items, string $id): int
{
    foreach ($items as $i => $it) {
        if ((string)($it['id'] ?? '') === $id) return (int)$i;
    }
    return -1;
}

function save_news_image_upload(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return '';
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) return null;

    $tmp = (string)($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) return null;

    $info = @getimagesize($tmp);
    if (!is_array($info) || empty($info['mime'])) return null;

    $ext = match ((string)$info['mime']) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        default => '',
    };
    if ($ext === '') return null;

    if (!ensure_dir(NEWS_UPLOAD_DIR)) return null;

    $name = bin2hex(random_bytes(12)) . '.' . $ext;
    $dest = rtrim(NEWS_UPLOAD_DIR, '/\\') . DIRECTORY_SEPARATOR . $name;

    if (!move_uploaded_file($tmp, $dest)) return null;

    return rtrim(NEWS_UPLOAD_PUBLIC_PREFIX, '/') . '/' . $name; // uploads/news/xxx.jpg
}

function load_news_combined(): array
{
    return load_local_news();
}

function append_inquiry(array $payload): bool
{
    ensure_dir(dirname(INQUIRIES_LOG_PATH));
    $line = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($line === false) return false;
    return file_put_contents(INQUIRIES_LOG_PATH, $line . PHP_EOL, FILE_APPEND | LOCK_EX) !== false;
}