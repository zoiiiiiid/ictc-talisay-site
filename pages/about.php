<?php
declare(strict_types=1);
?>
<main id="main" class="container py-5" style="max-width: 1100px;">
  <section class="mb-4">
    <h1 class="h3 fw-bold mb-2">About ICTC</h1>
    <p class="text-muted" style="max-width: 900px;">
      The <?= e(OFFICE_NAME) ?> is Talisay City’s public technology and digital empowerment hub. It provides free ICT
      services, supports e-governance needs, and delivers digital literacy and skills training—especially for youth,
      students, PWDs, and underserved community members.
    </p>
  </section>

  <section class="row g-4">
    <div class="col-lg-7">
      <div class="card shadow-sm" style="border-radius:12px;border:1px solid rgba(0,0,0,.08);">
        <div class="card-body">
          <h2 class="h5 fw-bold mb-3">General Information</h2>

          <div class="row g-3">
            <div class="col-md-6">
              <div class="fw-semibold">Office Name</div>
              <div class="text-muted"><?= e(OFFICE_NAME) ?></div>
            </div>
            <div class="col-md-6">
              <div class="fw-semibold">Institution Type</div>
              <div class="text-muted"><?= e(INSTITUTION_TYPE) ?></div>
            </div>
            <div class="col-md-6">
              <div class="fw-semibold">Parent Office</div>
              <div class="text-muted"><?= e(PARENT_OFFICE) ?></div>
            </div>
            <div class="col-md-6">
              <div class="fw-semibold">Main Department</div>
              <div class="text-muted"><?= e(MAIN_DEPARTMENT) ?></div>
            </div>
            <div class="col-md-12">
              <div class="fw-semibold">Office Address</div>
              <div class="text-muted"><?= e(OFFICE_ADDRESS) ?></div>
            </div>

            <div class="col-md-6">
              <div class="fw-semibold">Contact Person</div>
              <div class="text-muted"><?= e(CONTACT_PERSON) ?></div>
              <div class="text-muted small"><?= e(DESIGNATION) ?></div>
            </div>
            <div class="col-md-6">
              <div class="fw-semibold">Contact Details</div>
              <div class="text-muted"><?= e(CONTACT_NUMBER) ?> • <?= e(MOBILE_NUMBER) ?></div>
              <div class="text-muted"><?= e(EMAIL_ADDRESS) ?></div>
            </div>
          </div>

          <hr class="my-4">

          <h2 class="h5 fw-bold mb-2">Organizational Overview</h2>
          <p class="text-muted mb-0">
            The ICTC operates under the <?= e(PARENT_OFFICE) ?>, which is part of the <?= e(MAIN_DEPARTMENT) ?> of the City Government
            of Talisay. Launched in October 2024 as the Talisay City RIS Hub / Tech4ED Center, in partnership with DICT,
            it serves as the city’s digital innovation and community technology hub.
          </p>
        </div>
      </div>
    </div>

    <aside class="col-lg-5">
      <div class="card shadow-sm mb-3" style="border-radius:12px;border:1px solid rgba(0,0,0,.08);">
        <div class="card-body">
          <h2 class="h6 fw-bold mb-2">Quick Links</h2>
          <div class="d-grid gap-2">
            <a class="btn btn-outline-primary" href="<?= e(current_url_path('vision')) ?>"><i class="bi bi-bullseye me-2"></i>Vision & Mission</a>
            <a class="btn btn-outline-primary" href="<?= e(current_url_path('roles')) ?>"><i class="bi bi-list-check me-2"></i>Roles & Responsibilities</a>
            <a class="btn btn-outline-primary" href="<?= e(current_url_path('structure')) ?>"><i class="bi bi-diagram-3 me-2"></i>Organizational Structure</a>
            <a class="btn btn-outline-secondary" href="<?= e(current_url_path('programs')) ?>"><i class="bi bi-journal-text me-2"></i>Programs & Services</a>
          </div>
        </div>
      </div>

      <div class="card shadow-sm" style="border-radius:12px;border:1px solid rgba(0,0,0,.08);">
        <div class="card-body">
          <h2 class="h6 fw-bold mb-2">Office Hours</h2>
          <div class="text-muted mb-2"><i class="bi bi-clock me-2"></i><?= e(OFFICE_HOURS) ?></div>
          <div class="text-muted small">Walk-in public ICT services are subject to availability and proper-use policies.</div>
          <div class="mt-3">
            <a class="btn btn-primary w-100" href="<?= e(current_url_path('contact')) ?>"><i class="bi bi-geo-alt me-2"></i>How to Visit</a>
          </div>
        </div>
      </div>
    </aside>
  </section>
</main>