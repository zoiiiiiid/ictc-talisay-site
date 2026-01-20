<?php
declare(strict_types=1);
?>
<footer class="footer mt-5">
    <div class="container py-4">
        <div class="row g-3">
            <div class="col-md-7">
                <div class="fw-semibold"><?= e(OFFICE_NAME) ?></div>
                <div class="text-muted small">
                    Under <?= e(PARENT_OFFICE) ?> • <?= e(MAIN_DEPARTMENT) ?> • <?= e(INSTITUTION_TYPE) ?><br>
                    <?= e(OFFICE_ADDRESS) ?>
                </div>
            </div>
            <div class="col-md-5 text-md-end">
                <div class="small">
                    <div>Email: <a href="mailto:<?= e(EMAIL_ADDRESS) ?>"><?= e(EMAIL_ADDRESS) ?></a></div>
                    <div>Tel: <?= e(CONTACT_NUMBER) ?> • Mobile: <?= e(MOBILE_NUMBER) ?></div>
                    <div>Office Hours: <?= e(OFFICE_HOURS) ?></div>
                </div>
            </div>
        </div>

        <hr class="border-light-subtle my-3">

        <div class="d-flex justify-content-between flex-wrap gap-2 small text-muted">
            <div>© <?= date('Y') ?> <?= e(SITE_SHORT) ?></div>
            <div class="d-flex gap-3 flex-wrap">
                <a href="<?= e(current_url_path('news')) ?>">News</a>
                <a href="<?= e(current_url_path('contact')) ?>">Contact</a>
                <a href="<?= e(current_url_path('sitemap')) ?>">Site Map</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>