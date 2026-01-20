<?php
declare(strict_types=1);
?>
<main id="main" class="container py-5" style="max-width: 1100px;">
  <section class="page-hero mb-4">
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
      <div>
        <h1 class="h3 fw-bold mb-2">Internship Program</h1>
        <p class="text-muted mb-0">
          The ICTC serves as a learning and service environment for student interns and youth volunteers—providing exposure to
          public ICT operations, digital services support, and coordination with partner offices.
        </p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-primary" href="<?= e(current_url_path('contact')) ?>"><i class="bi bi-envelope me-2"></i>Apply / Inquire</a>
        <a class="btn btn-outline-primary" href="<?= e(current_url_path('structure')) ?>"><i class="bi bi-diagram-3 me-2"></i>Office Structure</a>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <div class="row g-3">
      <div class="col-lg-7 d-flex">
        <div class="card shadow-sm flex-fill">
          <div class="card-body">
            <h2 class="h5 fw-bold mb-2">Internship Overview</h2>
            <p class="text-muted mb-3">
              Interns support daily ICTC operations while developing practical skills in a government service setting.
              Placements are coordinated with schools and partner institutions.
            </p>
            <div class="d-flex flex-wrap gap-2">
              <span class="badge text-bg-light border"><i class="bi bi-clock me-1"></i><?= e(OFFICE_HOURS) ?></span>
              <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-mortarboard me-1"></i>IT/CS/IS/Comm</span>
              <span class="badge text-bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="bi bi-people me-1"></i>Youth Volunteers</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-5 d-flex">
        <div class="card shadow-sm flex-fill">
          <div class="card-body">
            <h2 class="h6 fw-bold mb-2">Core Areas of Work</h2>
            <ul class="mb-0 service-bullets">
              <li>ICT & technical support</li>
              <li>Digital communication & content support</li>
              <li>Public ICT assistance</li>
              <li>Youth & community programs</li>
              <li>Administrative support</li>
              <li>Professional & civic development</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <div class="section-title mb-3">
      <h2 class="h5 fw-bold mb-1">Special Exposure & Mentorship</h2>
      <div class="text-muted">Interns may gain insight into youth governance operations and ICT integration in public service.</div>
    </div>

    <div class="row g-3">
      <div class="col-lg-4 d-flex">
        <div class="card shadow-sm flex-fill service-card">
          <div class="card-body">
            <div class="service-icon"><i class="bi bi-building"></i></div>
            <h3 class="h6 fw-bold mb-2">LGU Service Environment</h3>
            <p class="text-muted mb-0">Exposure to office workflows, coordination, and service delivery standards.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 d-flex">
        <div class="card shadow-sm flex-fill service-card">
          <div class="card-body">
            <div class="service-icon"><i class="bi bi-diagram-3"></i></div>
            <h3 class="h6 fw-bold mb-2">Coordination & Programs</h3>
            <p class="text-muted mb-0">Participation in coordination activities involving LYDO, CSWDO, and partners.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 d-flex">
        <div class="card shadow-sm flex-fill service-card">
          <div class="card-body">
            <div class="service-icon"><i class="bi bi-tools"></i></div>
            <h3 class="h6 fw-bold mb-2">Practical ICT Skills</h3>
            <p class="text-muted mb-0">Hands-on support tasks aligned with public ICT services and digital assistance.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <div class="card shadow-sm info-strip">
      <div class="card-body">
        <div class="row g-3 align-items-center">
          <div class="col-lg-4">
            <div class="fw-bold mb-1">How to Apply (Suggested)</div>
            <div class="text-muted small">Coordination may vary per institution.</div>
          </div>
          <div class="col-lg-8">
            <div class="row g-2">
              <div class="col-md-3">
                <div class="step-item">
                  <div class="step-num">1</div>
                  <div>
                    <div class="fw-semibold">Prepare</div>
                    <div class="text-muted small">Endorsement letter</div>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="step-item">
                  <div class="step-num">2</div>
                  <div>
                    <div class="fw-semibold">Inquire</div>
                    <div class="text-muted small">Email / visit</div>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="step-item">
                  <div class="step-num">3</div>
                  <div>
                    <div class="fw-semibold">Schedule</div>
                    <div class="text-muted small">Orientation</div>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="step-item">
                  <div class="step-num">4</div>
                  <div>
                    <div class="fw-semibold">Deploy</div>
                    <div class="text-muted small">Start placement</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="small text-muted mt-2">
              <i class="bi bi-info-circle me-1"></i>Contact the ICTC for current slots and schedules.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="card shadow-sm cta-panel">
      <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
          <div class="fw-bold mb-1">Interested in an internship or volunteering?</div>
          <div class="text-muted">Send an inquiry and include your school/program and preferred dates.</div>
        </div>
        <a class="btn btn-primary" href="<?= e(current_url_path('contact')) ?>"><i class="bi bi-send me-2"></i>Send Inquiry</a>
      </div>
    </div>
  </section>
</main>