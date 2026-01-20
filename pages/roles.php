<?php
declare(strict_types=1);
?>
<main id="main" class="container py-5 about-wrap">

  <section class="about-hero mb-4">
    <div class="about-kicker mb-1">ROLES & RESPONSIBILITIES</div>
    <h1 class="h3 fw-bold mb-2">What the ICTC Does</h1>
    <p class="about-lead mb-0">
      The ICTC delivers public ICT access, supports LGU ICT systems, and runs digital literacy and capacity-building activities to expand digital inclusion in Talisay City.
    </p>
  </section>

  <section class="row g-4">
    <div class="col-lg-8">
      <div class="about-titlebar">
        <h2 class="h5">ICTC Functions</h2>
        <div class="about-badges d-flex gap-2 flex-wrap">
          <span class="badge text-bg-light border"><i class="bi bi-clock me-1"></i><?= e(OFFICE_HOURS) ?></span>
          <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-people me-1"></i>Public Service</span>
        </div>
      </div>

      <div class="accordion shadow-sm about-accordion" id="accRoles">
        <div class="accordion-item">
          <h3 class="accordion-header" id="r1h">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#r1" aria-expanded="true" aria-controls="r1">
              Public ICT access and assistance
            </button>
          </h3>
          <div id="r1" class="accordion-collapse collapse show" aria-labelledby="r1h" data-bs-parent="#accRoles">
            <div class="accordion-body">
              <ul class="about-list">
                <li>Offer free computer use, printing/scanning, and document assistance (subject to policy)</li>
                <li>Provide support for online applications and government e-services</li>
                <li>Guide users in basic digital tasks and safe online practices</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h3 class="accordion-header" id="r2h">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#r2" aria-expanded="false" aria-controls="r2">
              Trainings and digital literacy programs
            </button>
          </h3>
          <div id="r2" class="accordion-collapse collapse" aria-labelledby="r2h" data-bs-parent="#accRoles">
            <div class="accordion-body">
              <ul class="about-list">
                <li>Conduct ICT trainings and workshops for youth, students, PWDs, and underserved sectors</li>
                <li>Promote online safety and responsible digital citizenship</li>
                <li>Support skills development aligned with opportunities and employability</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h3 class="accordion-header" id="r3h">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#r3" aria-expanded="false" aria-controls="r3">
              LGU ICT support and operations
            </button>
          </h3>
          <div id="r3" class="accordion-collapse collapse" aria-labelledby="r3h" data-bs-parent="#accRoles">
            <div class="accordion-body">
              <ul class="about-list">
                <li>Provide ICT services and technical support to LGU offices and programs</li>
                <li>Maintain LGU ICT systems and platforms (as assigned)</li>
                <li>Support LYDO and CSWDO programs through technology-enabled assistance</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h3 class="accordion-header" id="r4h">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#r4" aria-expanded="false" aria-controls="r4">
              Talisay City RIS Hub / Tech4ED operations
            </button>
          </h3>
          <div id="r4" class="accordion-collapse collapse" aria-labelledby="r4h" data-bs-parent="#accRoles">
            <div class="accordion-body">
              Operate the community technology hub in partnership with DICT, supporting digital innovation activities and inclusive ICT access.
            </div>
          </div>
        </div>
      </div>

      <div class="card shadow-sm about-panel mt-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div>
            <div class="fw-bold mb-1">Looking for a specific service?</div>
            <div class="text-muted">Start with Programs & Services for walk-in support and training options.</div>
          </div>
          <a class="btn btn-primary" href="<?= e(current_url_path('programs')) ?>"><i class="bi bi-journal-text me-2"></i>Programs & Services</a>
        </div>
      </div>
    </div>

    <aside class="col-lg-4 about-sidebar">
      <div class="sticky-lg-top" style="top: 86px;">
        <div class="card shadow-sm mb-3">
          <div class="card-body">
            <div class="fw-bold mb-2">Related Pages</div>
            <div class="d-grid gap-2">
              <a class="btn btn-outline-primary" href="<?= e(current_url_path('vision')) ?>"><i class="bi bi-bullseye me-2"></i>Vision & Mission</a>
              <a class="btn btn-outline-primary" href="<?= e(current_url_path('structure')) ?>"><i class="bi bi-diagram-3 me-2"></i>Organizational Structure</a>
              <a class="btn btn-outline-secondary" href="<?= e(current_url_path('contact')) ?>"><i class="bi bi-telephone me-2"></i>Contact Us</a>
            </div>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-body">
            <div class="fw-bold mb-2">Quick Note</div>
            <div class="text-muted small">
              Public ICT services are generally walk-in. Capacity and availability may vary depending on demand and resources.
            </div>
          </div>
        </div>
      </div>
    </aside>
  </section>

</main>