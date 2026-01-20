<?php
declare(strict_types=1);

$id = trim((string)($_GET['id'] ?? ''));
$items = load_local_news();
$idx = $id !== '' ? find_news_index($items, $id) : -1;

if ($idx < 0) {
    http_response_code(404);
    ?>
    <main id="main" class="container py-5">
        <div class="alert alert-warning">Article not found. <a href="<?= e(current_url_path('news')) ?>">Back to News</a></div>
    </main>
    <?php
    return;
}

$item = $items[$idx];
$img = normalize_image_path((string)($item['image'] ?? ''));
$hero = $img !== '' ? url($img) : '';
?>
<main id="main" class="container py-5" style="max-width: 960px;">
    <a class="text-decoration-none small" href="<?= e(current_url_path('news')) ?>"><i class="bi bi-arrow-left"></i> Back to News</a>

    <header class="mt-3">
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <span class="badge text-bg-primary"><?= e($item['category']) ?></span>
            <span class="text-muted small"><?= e($item['date']) ?></span>
        </div>
        <h1 class="h3 fw-bold mt-2 mb-3"><?= e($item['title']) ?></h1>
        <?php if (!empty($item['summary'])): ?>
            <p class="lead text-muted"><?= e((string)$item['summary']) ?></p>
        <?php endif; ?>
    </header>

    <?php if ($hero !== ''): ?>
        <div class="article-hero mt-3" style="background-image:url('<?= e($hero) ?>')"></div>
    <?php endif; ?>

    <article class="article-body mt-4">
        <?= $item['content'] !== '' ? $item['content'] : '<div class="alert alert-secondary mb-0">No content yet.</div>' ?>
    </article>
</main>