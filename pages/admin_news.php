<?php
declare(strict_types=1);

require_admin();

$action = strtolower(trim((string)($_GET['action'] ?? '')));
$id = trim((string)($_GET['id'] ?? ''));

$errors = [];
$success = (string)($_GET['saved'] ?? '') === '1';

$items = load_local_news();

$title = '';
$date = date('Y-m-d');
$category = 'Announcement';
$summary = '';
$content = '';
$image = '';

if ($action === 'edit' && $id !== '') {
    $idx = find_news_index($items, $id);
    if ($idx >= 0) {
        $title = (string)$items[$idx]['title'];
        $date = (string)$items[$idx]['date'];
        $category = (string)$items[$idx]['category'];
        $summary = (string)$items[$idx]['summary'];
        $content = (string)$items[$idx]['content'];
        $image = (string)$items[$idx]['image'];
    } else {
        $errors[] = 'News item not found.';
        $action = '';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = strtolower(trim((string)($_POST['action'] ?? '')));
    $post_id = trim((string)($_POST['id'] ?? ''));

    if (!csrf_verify($_POST['csrf'] ?? null)) {
        $errors[] = 'Security check failed. Please refresh and try again.';
    } elseif ($post_action === 'delete') {
        $idx = find_news_index($items, $post_id);
        if ($idx < 0) {
            $errors[] = 'News item not found.';
        } else {
            array_splice($items, $idx, 1);
            if (!save_local_news($items)) $errors[] = 'Failed to save changes.';
            else { header('Location: ' . current_url_path('admin_news') . '&saved=1'); exit; }
        }
    } elseif ($post_action === 'save') {
        $title = trim((string)($_POST['title'] ?? ''));
        $date = trim((string)($_POST['date'] ?? ''));
        $category = trim((string)($_POST['category'] ?? 'Announcement'));
        $summary = trim((string)($_POST['summary'] ?? ''));
        $content = (string)($_POST['content'] ?? '');
        $keep_image = normalize_image_path((string)($_POST['keep_image'] ?? ''));

        if ($title === '') $errors[] = 'Title is required.';
        if ($date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) $errors[] = 'Date must be YYYY-MM-DD.';
        if ($category === '') $errors[] = 'Category is required.';
        if ($summary === '') $errors[] = 'Summary is required.';
        if (trim($content) === '') $errors[] = 'Full content is required.';

        $uploaded_path = null;
        if (isset($_FILES['image']) && is_array($_FILES['image'])) {
            $uploaded_path = save_news_image_upload($_FILES['image']);
            if ($uploaded_path === null) $errors[] = 'Image upload failed. Use JPG/PNG/WebP.';
        }

        if (empty($errors)) {
            $final_image = $keep_image;
            if ($uploaded_path !== null && $uploaded_path !== '') $final_image = $uploaded_path;

            $payload = [
                'id' => $post_id !== '' ? $post_id : bin2hex(random_bytes(8)),
                'title' => $title,
                'date' => $date,
                'category' => $category,
                'summary' => $summary,
                'content' => $content,
                'image' => $final_image,
                'external_url' => '',
                'source' => 'local',
                'slug' => slugify($title),
            ];

            $idx = find_news_index($items, $payload['id']);
            if ($idx >= 0) $items[$idx] = $payload; else $items[] = $payload;

            if (!save_local_news($items)) $errors[] = 'Failed to save changes.';
            else { header('Location: ' . current_url_path('admin_news') . '&saved=1'); exit; }
        }
    } else {
        $errors[] = 'Invalid action.';
    }
}

$items = load_local_news();
?>
<main id="main" class="container py-5">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Manage News</h1>
            <div class="text-muted small">Uploads are served from <code>uploads/news</code>.</div>
        </div>
    </div>

    <?php if ($success): ?><div class="alert alert-success">Saved successfully.</div><?php endif; ?>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h2 class="h5 fw-semibold mb-0">All Posts</h2>
                        <a class="btn btn-primary btn-sm" href="<?= e(current_url_path('admin_news')) ?>&action=add">Add New</a>
                    </div>
                    <hr>
                    <?php if (empty($items)): ?>
                        <div class="alert alert-secondary mb-0">No items yet.</div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($items as $it): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                                <span class="badge text-bg-primary"><?= e($it['category']) ?></span>
                                                <span class="text-muted small"><?= e($it['date']) ?></span>
                                            </div>
                                            <div class="fw-semibold mt-1"><?= e($it['title']) ?></div>
                                            <div class="text-muted small"><?= e((string)$it['summary']) ?></div>
                                            <div class="small mt-1">
                                                <a href="<?= e(url_for_news($it['id'], $it['slug'])) ?>" target="_blank" rel="noopener noreferrer">Preview</a>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 flex-shrink-0">
                                            <a class="btn btn-outline-primary btn-sm" href="<?= e(current_url_path('admin_news')) ?>&action=edit&id=<?= e(rawurlencode($it['id'])) ?>">Edit</a>
                                            <form method="post" action="<?= e(current_url_path('admin_news')) ?>" onsubmit="return confirm('Delete this item?');">
                                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= e($it['id']) ?>">
                                                <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-3"><?= $action === 'edit' ? 'Edit Post' : 'Add Post' ?></h2>

                    <form method="post" action="<?= e(current_url_path('admin_news')) ?>" enctype="multipart/form-data">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" name="id" value="<?= e($action === 'edit' ? $id : '') ?>">
                        <input type="hidden" name="keep_image" value="<?= e($image) ?>">

                        <div class="mb-3">
                            <label class="form-label" for="title">Title</label>
                            <input class="form-control" id="title" name="title" value="<?= e($title) ?>" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="date">Date</label>
                                <input class="form-control" id="date" name="date" value="<?= e($date) ?>" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label" for="category">Category</label>
                                <input class="form-control" id="category" name="category" value="<?= e($category) ?>" required>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label" for="summary">Summary</label>
                            <textarea class="form-control" id="summary" name="summary" rows="2" required><?= e($summary) ?></textarea>
                        </div>

                        <div class="mt-3">
                            <label class="form-label" for="content">Full Content (simple HTML)</label>
                            <textarea class="form-control" id="content" name="content" rows="10" required><?= e($content) ?></textarea>
                        </div>

                        <div class="mt-3">
                            <label class="form-label" for="image">Photo (JPG/PNG/WebP)</label>
                            <input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                            <?php if (!empty($image)): ?>
                                <div class="small mt-2">Current: <a href="<?= e(url(normalize_image_path($image))) ?>" target="_blank"><?= e($image) ?></a></div>
                            <?php endif; ?>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button class="btn btn-primary" type="submit">Save</button>
                            <a class="btn btn-outline-secondary" href="<?= e(current_url_path('admin_news')) ?>">Clear</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</main>