<?php
declare(strict_types=1);
?>
<main id="main" class="container py-5" style="max-width: 1100px;">
  <section class="page-hero mb-4">
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
      <div>
        <h1 class="h3 fw-bold mb-2">Opportunities & Beneficiaries</h1>
        <p class="text-muted mb-0">
          The ICTC prioritizes inclusive access—supporting learners, jobseekers, PWDs, and underserved community members through ICT services and trainings.
        </p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-primary" href="<?= e(current_url_path('programs')) ?>"><i class="bi bi-journal-text me-2"></i>See Services</a>
        <a class="btn btn-outline-primary" href="<?= e(current_url_path('internship')) ?>"><i class="bi bi-people me-2"></i>Internship Program</a>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <div class="row g-3">
      <div class="col-lg-3 col-md-6 d-flex">
        <div class="card shadow-sm flex-fill service-card">
          <div class="card-body">
            <div class="service-icon"><i class="bi bi-mortarboard"></i></div>
            <div class="fw-bold mb-1">Student Interns</div>
            <div class="text-muted small">IT, CS, IS, Communication, and related programs.</div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 d-flex">
        <div class="card shadow-sm flex-fill service-card">
          <div class="card-body">
            <div class="service-icon"><i class="bi bi-person-workspace"></i></div>
            <div class="fw-bold mb-1">Out-of-School Youth</div>
            <div class="text-muted small">Skills training and guided access to digital services.</div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 d-flex">
        <div class="card shadow-sm flex-fill service-card">
          <div class="card-body">
            <div class="service-icon"><i class="bi bi-universal-access-circle"></i></div>
            <div class="fw-bold mb-1">Persons with Disabilities</div>
            <div class="text-muted small">Inclusive support for ICT access and digital literacy.</div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 d-flex">
        <div class="card shadow-sm flex-fill service-card">
          <div class="card-body">
            <div class="service-icon"><i class="bi bi-people"></i></div>
            <div class="fw-bold mb-1">Underserved Communities</div>
            <div class="text-muted small">Access to ICT tools and e-service assistance.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5 fw-bold mb-2">What beneficiaries can expect</h2>
        <div class="row g-3">
          <div class="col-lg-6">
            <ul class="mb-0 service-bullets">
              <li>Guided support for online forms and e-services</li>
              <li>Basic document assistance and digital file preparation</li>
              <li>Digital literacy orientations and learning sessions</li>
            </ul>
          </div>
          <div class="col-lg-6">
            <ul class="mb-0 service-bullets">
              <li>Access to computers for learning and applications</li>
              <li>Opportunities for youth engagement and volunteering</li>
              <li>Coordination with schools and partner institutions</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="card shadow-sm cta-panel">
      <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
          <div class="fw-bold mb-1">Need help finding the right service?</div>
          <div class="text-muted">Visit the ICTC or contact us—staff will guide you to the appropriate assistance.</div>
        </div>
        <a class="btn btn-primary" href="<?= e(current_url_path('contact')) ?>"><i class="bi bi-telephone me-2"></i>Contact ICTC</a>
      </div>
    </div>
  </section>
</main>