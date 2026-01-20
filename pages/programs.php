<?php
declare(strict_types=1);
?>
<main id="main" class="container py-5" style="max-width: 1140px;">

  <!-- Header -->
  <section class="mb-4">
    <h1 class="h3 fw-bold mb-2">Programs & Services</h1>
    <p class="text-muted mb-0" style="max-width: 820px;">
      The ICTC provides free public ICT access, guided e-services assistance, and skills training programs that support
      digital inclusion, youth empowerment, and technology-enabled public services in Talisay City.
    </p>
  </section>

  <!-- At a glance (high priority, calm block) -->
  <section class="mb-4">
    <div class="card shadow-sm gov-panel">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-lg-4">
            <div class="fw-bold mb-1">All information about our Programs & Services can be found here</div>
            <div class="text-muted small">For more inquiries, please don't hesitate to contact us.</div>
          </div>

          <div class="col-lg-8">
            <div class="row g-2">
              <div class="col-md-4">
                <div class="mini-tile">
                  <div class="mini-ico"><i class="bi bi-clock"></i></div>
                  <div>
                    <div class="fw-semibold">Office Hours</div>
                    <div class="text-muted small"><?= e(OFFICE_HOURS) ?></div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mini-tile">
                  <div class="mini-ico"><i class="bi bi-people"></i></div>
                  <div>
                    <div class="fw-semibold">Who can avail</div>
                    <div class="text-muted small">All residents (priority: youth, students, PWDs, underserved)</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mini-tile">
                  <div class="mini-ico"><i class="bi bi-card-checklist"></i></div>
                  <div>
                    <div class="fw-semibold">Bring when applicable</div>
                    <div class="text-muted small">Valid ID, files/requirements (USB/email)</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-3 d-flex gap-2 flex-wrap">
              <a class="btn btn-primary btn-sm" href="<?= e(current_url_path('contact')) ?>">
                <i class="bi bi-geo-alt me-1"></i>Visit / Contact
              </a>
              <a class="btn btn-outline-primary btn-sm" href="<?= e(current_url_path('news')) ?>">
                <i class="bi bi-newspaper me-1"></i>View Updates
              </a>
              <a class="btn btn-outline-secondary btn-sm" href="<?= e(current_url_path('internship')) ?>">
                <i class="bi bi-people me-1"></i>Internship Program
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Category chooser (where eyes should go next) -->
  <section class="mb-4">
    <div class="row g-3">
      <div class="col-lg-4 d-flex">
        <a class="card shadow-sm flex-fill gov-choice" href="#public-ict">
          <div class="card-body">
            <div class="choice-ico"><i class="bi bi-pc-display"></i></div>
            <div class="fw-bold mb-1">Public ICT Services</div>
            <div class="text-muted small mb-2">Walk-in computer use, printing/scanning, and online assistance.</div>
            <div class="small text-muted">Go to section <i class="bi bi-arrow-down"></i></div>
          </div>
        </a>
      </div>
      <div class="col-lg-4 d-flex">
        <a class="card shadow-sm flex-fill gov-choice" href="#trainings">
          <div class="card-body">
            <div class="choice-ico"><i class="bi bi-mortarboard"></i></div>
            <div class="fw-bold mb-1">Trainings & Workshops</div>
            <div class="text-muted small mb-2">Digital literacy, productivity tools, safety, youth ICT skills.</div>
            <div class="small text-muted">Go to section <i class="bi bi-arrow-down"></i></div>
          </div>
        </a>
      </div>
      <div class="col-lg-4 d-flex">
        <a class="card shadow-sm flex-fill gov-choice" href="#engagement">
          <div class="card-body">
            <div class="choice-ico"><i class="bi bi-people"></i></div>
            <div class="fw-bold mb-1">Youth & Community</div>
            <div class="text-muted small mb-2">Outreach, inclusion programs, volunteering and coordination.</div>
            <div class="small text-muted">Go to section <i class="bi bi-arrow-down"></i></div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Main content + sticky sidebar -->
  <section class="row g-4">
    <!-- Left: content -->
    <div class="col-lg-8">

      <!-- Public ICT -->
      <section id="public-ict" class="mb-4">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-2">
          <h2 class="h5 fw-bold mb-0">Public ICT Services</h2>
          <div class="d-flex gap-2 flex-wrap">
            <span class="badge text-bg-light border"><i class="bi bi-clock me-1"></i><?= e(OFFICE_HOURS) ?></span>
            <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-people me-1"></i>All Residents</span>
          </div>
        </div>
        <p class="text-muted mb-3">
          Walk-in services for residents needing computer access, basic documentation support, and guided assistance for online submissions.
        </p>

        <div class="accordion shadow-sm" id="accPublic">
          <div class="accordion-item">
            <h3 class="accordion-header" id="p1h">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#p1" aria-expanded="true" aria-controls="p1">
                Free computer use
              </button>
            </h3>
            <div id="p1" class="accordion-collapse collapse show" aria-labelledby="p1h" data-bs-parent="#accPublic">
              <div class="accordion-body">
                <ul class="gov-list mb-0">
                  <li>Basic browsing and online forms</li>
                  <li>Document creation (letters, resumes, simple reports)</li>
                  <li>Guidance for first-time users</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="p2h">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p2" aria-expanded="false" aria-controls="p2">
                Printing and scanning support
              </button>
            </h3>
            <div id="p2" class="accordion-collapse collapse" aria-labelledby="p2h" data-bs-parent="#accPublic">
              <div class="accordion-body">
                <ul class="gov-list mb-0">
                  <li>Scanning and file conversion (PDF/JPG)</li>
                  <li>Basic formatting and document preparation</li>
                  <li>Guidance for uploading/submission</li>
                </ul>
                <div class="small text-muted mt-2">
                  Note: Printing/scanning availability depends on policy and resources.
                </div>
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="p3h">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p3" aria-expanded="false" aria-controls="p3">
                Government e-services assistance
              </button>
            </h3>
            <div id="p3" class="accordion-collapse collapse" aria-labelledby="p3h" data-bs-parent="#accPublic">
              <div class="accordion-body">
                <ul class="gov-list mb-0">
                  <li>Guided assistance for online applications</li>
                  <li>Account setup and navigation support</li>
                  <li>Basic troubleshooting during submission</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Trainings -->
      <section id="trainings" class="mb-4">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-2">
          <h2 class="h5 fw-bold mb-0">Trainings & Workshops</h2>
          <div class="d-flex gap-2 flex-wrap">
            <span class="badge text-bg-light border"><i class="bi bi-clock me-1"></i><?= e(OFFICE_HOURS) ?></span>
            <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-mortarboard me-1"></i>Students / Youth</span>
            <span class="badge text-bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="bi bi-universal-access-circle me-1"></i>PWD-inclusive</span>
          </div>
        </div>
        <p class="text-muted mb-3">
          Trainings are delivered through scheduled batches or coordinated requests with schools and partners.
        </p>

        <div class="accordion shadow-sm" id="accTrain">
          <div class="accordion-item">
            <h3 class="accordion-header" id="t1h">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#t1" aria-expanded="true" aria-controls="t1">
                Basic computer literacy
              </button>
            </h3>
            <div id="t1" class="accordion-collapse collapse show" aria-labelledby="t1h" data-bs-parent="#accTrain">
              <div class="accordion-body">
                <ul class="gov-list mb-0">
                  <li>Computer basics and file management</li>
                  <li>Email fundamentals and safe browsing</li>
                  <li>Typing and productivity habits</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="t2h">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#t2" aria-expanded="false" aria-controls="t2">
                Digital productivity tools
              </button>
            </h3>
            <div id="t2" class="accordion-collapse collapse" aria-labelledby="t2h" data-bs-parent="#accTrain">
              <div class="accordion-body">
                <ul class="gov-list mb-0">
                  <li>Documents, spreadsheets, presentations</li>
                  <li>Resume formatting and templates</li>
                  <li>Organizing and submitting requirements</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="t3h">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#t3" aria-expanded="false" aria-controls="t3">
                Online safety & digital citizenship
              </button>
            </h3>
            <div id="t3" class="accordion-collapse collapse" aria-labelledby="t3h" data-bs-parent="#accTrain">
              <div class="accordion-body">
                <ul class="gov-list mb-0">
                  <li>Privacy, scams, and account protection</li>
                  <li>Responsible online behavior</li>
                  <li>Safe use of devices and public ICT</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Engagement -->
      <section id="engagement" class="mb-2">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-2">
          <h2 class="h5 fw-bold mb-0">Youth & Community Engagement</h2>
          <div class="d-flex gap-2 flex-wrap">
            <span class="badge text-bg-light border"><i class="bi bi-clock me-1"></i><?= e(OFFICE_HOURS) ?></span>
            <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-people me-1"></i>Youth / Community</span>
          </div>
        </div>
        <p class="text-muted mb-3">
          Programs that strengthen digital inclusion through outreach, volunteering, internships, and partner coordination.
        </p>

        <div class="accordion shadow-sm" id="accEng">
          <div class="accordion-item">
            <h3 class="accordion-header" id="e1h">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#e1" aria-expanded="true" aria-controls="e1">
                Community ICT outreach
              </button>
            </h3>
            <div id="e1" class="accordion-collapse collapse show" aria-labelledby="e1h" data-bs-parent="#accEng">
              <div class="accordion-body">
                <ul class="gov-list mb-0">
                  <li>Digital inclusion programs for OSY, PWDs, underserved sectors</li>
                  <li>Support activities with schools and partners</li>
                  <li>Community learning sessions when scheduled</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header" id="e2h">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#e2" aria-expanded="false" aria-controls="e2">
                Volunteer and internship support
              </button>
            </h3>
            <div id="e2" class="accordion-collapse collapse" aria-labelledby="e2h" data-bs-parent="#accEng">
              <div class="accordion-body">
                <ul class="gov-list mb-0">
                  <li>Student internships (IT/CS/IS/Communication)</li>
                  <li>Youth volunteer opportunities</li>
                  <li>Mentorship exposure through LYDO/CSWDO programs</li>
                </ul>
                <div class="mt-2">
                  <a class="text-decoration-none" href="<?= e(current_url_path('internship')) ?>">
                    View Internship Program <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="mt-4">
        <div class="card shadow-sm gov-panel">
          <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
              <div class="fw-bold mb-1">Need help with an online application or document?</div>
              <div class="text-muted">Visit the ICTC during office hours or contact us for guidance.</div>
            </div>
            <a class="btn btn-primary" href="<?= e(current_url_path('contact')) ?>">
              <i class="bi bi-telephone me-2"></i>Contact ICTC
            </a>
          </div>
        </div>
      </section>

    </div>

    <!-- Right: sticky sidebar (reduces scanning + gives next action) -->
    <aside class="col-lg-4">
      <div class="sticky-lg-top" style="top: 86px;">
        <div class="card shadow-sm mb-3 gov-panel">
          <div class="card-body">
            <div class="fw-bold mb-2">Before you visit</div>
            <ul class="gov-list mb-0">
              <li>Bring a valid ID when applicable</li>
              <li>Prepare your files (USB/email/cloud)</li>
              <li>Know your target service (e.g., application, scanning, training)</li>
            </ul>
          </div>
        </div>

        <div class="card shadow-sm mb-3 gov-panel">
          <div class="card-body">
            <div class="fw-bold mb-2">Quick contact</div>
            <div class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i><?= e(OFFICE_ADDRESS) ?></div>
            <div class="text-muted small mb-1"><i class="bi bi-telephone me-1"></i><?= e(CONTACT_NUMBER) ?></div>
            <div class="text-muted small"><i class="bi bi-envelope me-1"></i><?= e(EMAIL_ADDRESS) ?></div>

            <div class="d-grid gap-2 mt-3">
              <a class="btn btn-outline-primary" href="<?= e(current_url_path('contact')) ?>">
                <i class="bi bi-chat-dots me-2"></i>Contact Page
              </a>
              <a class="btn btn-outline-secondary" href="<?= e(current_url_path('sitemap')) ?>">
                <i class="bi bi-diagram-3 me-2"></i>Site Map
              </a>
            </div>
          </div>
        </div>

        <div class="card shadow-sm gov-panel">
          <div class="card-body">
            <div class="fw-bold mb-2">Recommended for</div>
            <div class="d-flex flex-wrap gap-2">
              <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle">Students</span>
              <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle">OSY</span>
              <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle">PWDs</span>
              <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle">All Residents</span>
            </div>
          </div>
        </div>
      </div>
    </aside>
  </section>

</main>