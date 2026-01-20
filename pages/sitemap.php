<?php
declare(strict_types=1);

$items = [
    ['home', 'Home'],
    ['about', 'About ICTC'],
    ['vision', 'Vision, Mission & Core Mandate'],
    ['roles', 'Roles & Responsibilities'],
    ['programs', 'Programs & Services'],
    ['structure', 'Organizational Structure'],
    ['internship', 'Internship Program'],
    ['opportunities', 'Opportunities & Beneficiaries'],
    ['news', 'News & Updates'],
    ['contact', 'Contact Us'],
];
?>
<main id="main" class="container py-5">
    <h1 class="h3 fw-bold mb-4">Site Map</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-2">
                <?php foreach ($items as [$key, $label]): ?>
                    <div class="col-md-6">
                        <a class="sitemap-link" href="<?= e(current_url_path($key)) ?>"><?= e($label) ?></a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>