<?php
declare(strict_types=1);
?>
<main id="main" class="container py-5 about-wrap">

  <section class="about-hero mb-4">
    <div class="about-kicker mb-1">VISION & MISSION</div>
    <h1 class="h3 fw-bold mb-2">Guiding Direction of the ICTC</h1>
    <p class="about-lead mb-0">
      Our vision and mission describe what we aim to build for Talisay City and how we deliver digital services and skills training for inclusive growth.
    </p>
  </section>

  <section class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm about-panel mb-3">
        <div class="card-body">
          <div class="d-flex gap-3 align-items-start">
            <div class="about-choice-ico" style="margin:0"><i class="bi bi-eye"></i></div>
            <div>
              <h2 class="h5 fw-bold mb-2">Vision</h2>
              <p class="mb-0 text-muted">
                To build a digitally empowered, inclusive, and youth-driven Talisay City where every citizen has access to technology and opportunity.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="card shadow-sm about-panel">
        <div class="card-body">
          <div class="d-flex gap-3 align-items-start">
            <div class="about-choice-ico" style="margin:0"><i class="bi bi-flag"></i></div>
            <div>
              <h2 class="h5 fw-bold mb-2">Mission</h2>
              <p class="mb-0 text-muted">
                To promote digital literacy, strengthen e-governance, and empower youth and communities through accessible ICT programs and technology-enabled public services.
              </p>
            </div>
          </div>
        </div>
      </div>

      <section class="about-section mt-4">
        <div class="about-titlebar">
          <h2 class="h5">Core Mandate</h2>
          <div class="about-badges d-flex gap-2 flex-wrap">
            <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-shield-check me-1"></i>Digital Inclusion</span>
            <span class="badge text-bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="bi bi-building me-1"></i>E-governance Support</span>
          </div>
        </div>

        <div class="accordion shadow-sm about-accordion" id="accMandate">
          <div class="accordion-item">
            <h3 class="accordion-header" id="m1h">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#m1" aria-expanded="true" aria-controls="m1">
                Provide accessible ICT services for the public
              </button>
            </h3>
            <div id="m1" class="accordion-collapse collapse show" aria-labelledby="m1h" data-bs-parent="#accMandate">
              <div class="accordion-body">
                Walk-in computer use, basic document assistance, and guided support for online services—prioritizing inclusion for youth, PWDs, and underserved sectors.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="m2h">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#m2" aria-expanded="false" aria-controls="m2">
                Build digital skills through trainings and workshops
              </button>
            </h3>
            <div id="m2" class="accordion-collapse collapse" aria-labelledby="m2h" data-bs-parent="#accMandate">
              <div class="accordion-body">
                Digital literacy, productivity tools, online safety, and youth ICT skills development—delivered through scheduled batches or partner coordination.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="m3h">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#m3" aria-expanded="false" aria-controls="m3">
                Support technology-enabled public service delivery
              </button>
            </h3>
            <div id="m3" class="accordion-collapse collapse" aria-labelledby="m3h" data-bs-parent="#accMandate">
              <div class="accordion-body">
                Provide technical support aligned with LGU systems and platforms, and assist offices and programs in improving service delivery through ICT.
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <aside class="col-lg-4 about-sidebar">
      <div class="sticky-lg-top" style="top: 86px;">
        <div class="card shadow-sm mb-3">
          <div class="card-body">
            <div class="fw-bold mb-2">Related Pages</div>
            <div class="d-grid gap-2">
              <a class="btn btn-outline-primary" href="<?= e(current_url_path('about')) ?>"><i class="bi bi-info-circle me-2"></i>About ICTC</a>
              <a class="btn btn-outline-primary" href="<?= e(current_url_path('roles')) ?>"><i class="bi bi-list-check me-2"></i>Roles & Responsibilities</a>
              <a class="btn btn-outline-primary" href="<?= e(current_url_path('structure')) ?>"><i class="bi bi-diagram-3 me-2"></i>Organizational Structure</a>
            </div>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-body">
            <div class="fw-bold mb-2">Need services now?</div>
            <div class="text-muted small mb-3">Visit ICTC during office hours for walk-in assistance.</div>
            <a class="btn btn-primary w-100" href="<?= e(current_url_path('programs')) ?>"><i class="bi bi-journal-text me-2"></i>Programs & Services</a>
          </div>
        </div>
      </div>
    </aside>
  </section>

</main>