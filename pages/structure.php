<?php
declare(strict_types=1);
?>
<main id="main" class="container py-5 about-wrap">
  <section class="about-hero mb-4">
    <div class="about-kicker mb-1">ORGANIZATIONAL STRUCTURE</div>
    <h1 class="h3 fw-bold mb-2">Governance, Management & Coordination</h1>
    <p class="about-lead">
      A clear view of how the ICTC is organized within the City Government of Talisay and how it coordinates with partner offices.
    </p>
  </section>

  <section class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm about-panel">
        <div class="card-body">
          <div class="fw-bold mb-1">Organizational Chart</div>
          <div class="text-muted small mb-3">
            This structure reflects governance oversight, ICTC management, personnel support, and coordinating partners.
          </div>

          <div class="org-chart">

            <!-- Level 1 -->
            <div class="org-row">
              <div class="org-node">
                <div class="org-card">
                  <div class="org-title"><i class="bi bi-building me-2"></i>City Mayor</div>
                  <div class="org-sub">Hon. Atty. Rowena “Weng” Lizares</div>
                  <div class="org-meta">
                    <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle">Oversight</span>
                    <span class="badge text-bg-light border">LGU Leadership</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="org-connector"></div>

            <!-- Level 2 -->
            <div class="org-row">
              <div class="org-node">
                <div class="org-card">
                  <div class="org-title"><i class="bi bi-heart-pulse me-2"></i><?= e(MAIN_DEPARTMENT) ?></div>
                  <div class="org-sub">City Social Welfare and Development Office (CSWDO)</div>
                  <div class="org-meta">
                    <span class="badge text-bg-light border">Department</span>
                    <span class="badge text-bg-secondary-subtle text-secondary border border-secondary-subtle">Program Support</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="org-connector"></div>

            <!-- Level 3 -->
            <div class="org-row">
              <div class="org-node">
                <div class="org-card">
                  <div class="org-title"><i class="bi bi-people me-2"></i><?= e(PARENT_OFFICE) ?></div>
                  <div class="org-sub">Local Youth Development Office (LYDO)</div>
                  <div class="org-meta">
                    <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle">Parent Office</span>
                    <span class="badge text-bg-light border">Youth Programs</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="org-connector"></div>

            <!-- Level 4 -->
            <div class="org-row">
              <div class="org-node">
                <div class="org-card">
                  <div class="org-title"><i class="bi bi-person-badge me-2"></i>ICTC Management</div>
                  <div class="org-sub"><?= e(CONTACT_PERSON) ?> — <?= e(DESIGNATION) ?></div>
                  <div class="org-meta">
                    <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle">Center Head</span>
                    <span class="badge text-bg-light border">Operations</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="org-connector"></div>
            <div class="org-connector-wide"></div>

            <!-- Level 5 (branches) -->
            <div class="org-grid org-branch mt-3">
              <div class="org-mini">
                <div class="fw-bold"><i class="bi bi-tools me-2"></i>ICTC Personnel</div>
                <ul class="about-list">
                  <li>ICT Technical Staff</li>
                  <li>Administrative Support Staff</li>
                  <li>Program Facilitators / Trainers (as updated by LYDO)</li>
                </ul>
              </div>

              <div class="org-mini">
                <div class="fw-bold"><i class="bi bi-mortarboard me-2"></i>Interns & Youth Volunteers</div>
                <ul class="about-list">
                  <li>Student Interns (IT, CS, IS, Communication)</li>
                  <li>Out-of-School Youth</li>
                  <li>PWD youth participants</li>
                  <li>Community volunteers</li>
                </ul>
                <div class="small mt-2">
                  <a class="text-decoration-none" href="<?= e(current_url_path('internship')) ?>">
                    View Internship Program <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>

          </div><!-- /org-chart -->
        </div>
      </div>

      <div class="card shadow-sm about-panel mt-4">
        <div class="card-body">
          <div class="fw-bold mb-2">Coordinating Offices & Partners</div>
          <div class="row g-2">
            <div class="col-md-6"><div class="org-mini"><div class="fw-bold">Office of the City Mayor</div><div class="text-muted small">Policy direction, oversight, coordination.</div></div></div>
            <div class="col-md-6"><div class="org-mini"><div class="fw-bold">CSWDO</div><div class="text-muted small">Department support and program alignment.</div></div></div>
            <div class="col-md-6"><div class="org-mini"><div class="fw-bold">LYDO</div><div class="text-muted small">Youth programs, volunteer & intern coordination.</div></div></div>
            <div class="col-md-6"><div class="org-mini"><div class="fw-bold">DICT</div><div class="text-muted small">Tech4ED / RIS Hub partnership support.</div></div></div>
            <div class="col-md-12"><div class="org-mini"><div class="fw-bold">Schools & Partner Institutions</div><div class="text-muted small">Training coordination, internship deployment, community programs.</div></div></div>
          </div>
        </div>
      </div>
    </div>

    <aside class="col-lg-4">
      <div class="sticky-lg-top" style="top: 86px;">
        <div class="card shadow-sm org-side mb-3">
          <div class="card-body">
            <div class="fw-bold mb-2">Quick Contact</div>
            <div class="text-muted small mb-1"><i class="bi bi-geo-alt me-2"></i><?= e(OFFICE_ADDRESS) ?></div>
            <div class="text-muted small mb-1"><i class="bi bi-telephone me-2"></i><?= e(CONTACT_NUMBER) ?></div>
            <div class="text-muted small"><i class="bi bi-envelope me-2"></i><?= e(EMAIL_ADDRESS) ?></div>
            <div class="d-grid gap-2 mt-3">
              <a class="btn btn-outline-primary" href="<?= e(current_url_path('contact')) ?>"><i class="bi bi-geo-alt me-2"></i>Contact Page</a>
              <a class="btn btn-outline-secondary" href="<?= e(current_url_path('roles')) ?>"><i class="bi bi-list-check me-2"></i>Roles & Responsibilities</a>
            </div>
          </div>
        </div>

        <div class="card shadow-sm org-side">
          <div class="card-body">
            <div class="fw-bold mb-2">Notes</div>
            <ul class="about-list">
              <li>Staffing and facilitators may be updated as needed by LYDO.</li>
              <li>Volunteer and internship participation is coordinated with partner schools.</li>
              <li>Partner engagements vary per program schedule and availability.</li>
            </ul>
          </div>
        </div>
      </div>
    </aside>
  </section>
</main>