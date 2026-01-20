<?php
declare(strict_types=1);

$items = load_local_news();

$categories = array_values(array_unique(array_map(static fn(array $n): string => (string)$n['category'], $items)));
sort($categories);
$filter = trim((string)($_GET['category'] ?? ''));

if ($filter !== '') {
    $items = array_values(array_filter($items, static fn(array $n): bool => strtolower((string)$n['category']) === strtolower($filter)));
}
?>
<main id="main" class="container py-5">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">News & Updates</h1>
            <div class="text-muted small">Showing admin-posted updates.</div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-outline-primary btn-sm" href="<?= e(current_url_path('news')) ?>">All</a>
            <?php foreach ($categories as $cat): ?>
                <a class="btn btn-outline-primary btn-sm" href="<?= e(current_url_path('news')) ?>&category=<?= e(rawurlencode($cat)) ?>"><?= e($cat) ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($items)): ?>
        <div class="alert alert-secondary mb-0">No news yet.</div>
    <?php else: ?>
        <div class="row g-3 align-items-stretch">
            <?php foreach ($items as $item): ?>
                <?php
                $href = url_for_news($item['id'], $item['slug']);
                $img = normalize_image_path((string)($item['image'] ?? ''));
                $bg = $img !== '' ? url($img) : '';
                ?>
                <div class="col-lg-6 d-flex">
                <a class="news-card-link flex-fill d-flex" href="<?= e($href) ?>">
                    <div class="card shadow-sm news-card flex-fill">
                    <?php if ($bg !== ''): ?>
                        <div class="news-thumb" style="background-image:url('<?= e($bg) ?>')"></div>
                    <?php else: ?>
                        <div class="news-thumb news-thumb-empty"></div>
                    <?php endif; ?>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                        <span class="badge text-bg-primary"><?= e($item['category']) ?></span>
                        <span class="text-muted small"><?= e($item['date']) ?></span>
                        </div>

                        <h2 class="h5 fw-semibold mt-2 mb-2 news-title"><?= e($item['title']) ?></h2>
                        <p class="text-muted mb-0 news-summary"><?= e((string)$item['summary']) ?></p>

                        <div class="small mt-2 text-muted news-footer">
                        Read full article <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                    </div>
                </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>