<?php
declare(strict_types=1);

$news = array_slice(load_local_news(), 0, 4);
?>
<main id="main" class="container py-5">

  <!-- Hero -->
  <section class="home-hero mb-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <p class="badge text-bg-primary-subtle text-primary mb-2">
          INFORMATION & COMMUNICATION TECHNOLOGY CENTER (ICTC)
        </p>

        <h1 class="display-6 fw-bold mb-3">
          Digital services and skills training for a more connected Talisay City.
        </h1>

        <p class="lead text-muted mb-4">
          The <?= e(OFFICE_NAME) ?> is the City Government’s public technology hub—supporting digital literacy,
          e-governance assistance, and inclusive access to ICT tools and services for youth and communities.
        </p>

        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-primary btn-lg" href="<?= e(current_url_path('programs')) ?>">
            <i class="bi bi-journal-text me-2"></i>Explore Programs
          </a>
          <a class="btn btn-outline-primary btn-lg" href="<?= e(current_url_path('contact')) ?>">
            <i class="bi bi-geo-alt me-2"></i>Visit the ICTC
          </a>
        </div>

        <div class="home-hero-meta mt-4">
          <div class="d-flex flex-wrap gap-3 small text-muted">
            <span><i class="bi bi-clock me-1"></i><?= e(OFFICE_HOURS) ?></span>
            <span><i class="bi bi-telephone me-1"></i><?= e(CONTACT_NUMBER) ?></span>
            <span><i class="bi bi-envelope me-1"></i><?= e(EMAIL_ADDRESS) ?></span>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="hero-photo-card shadow-sm">
          <!-- Put your preferred photo here:
               PUBLIC_HTML/assets/img/home-hero.jpg
               (any jpg/png) -->
          <div class="hero-photo"
               style="background-image: url('<?= e(url('assets/img/home-hero.jpg')) ?>');"></div>

          <div class="p-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
              <div class="fw-semibold">Public ICT Hub • Tech4ED / RIS Hub</div>
              <a class="small text-decoration-none" href="<?= e(current_url_path('about')) ?>">
                About ICTC <i class="bi bi-arrow-right"></i>
              </a>
            </div>
            <div class="text-muted small mt-1">
              Free access, guided assistance, and trainings designed for students, OSY, PWDs, and underserved sectors.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Key Services -->
  <section class="mb-5">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
      <div>
        <h2 class="h4 fw-bold mb-1">Key Services</h2>
        <div class="text-muted">
          What you can do at the ICTC—supported by staff and partner programs.
        </div>
      </div>
      <a class="btn btn-outline-primary btn-sm" href="<?= e(current_url_path('programs')) ?>">
        View all services
      </a>
    </div>

    <div class="row g-3">
      <div class="col-lg-4 d-flex">
        <div class="card shadow-sm flex-fill home-service-card">
          <div class="card-body">
            <div class="service-icon">
              <i class="bi bi-pc-display"></i>
            </div>
            <h3 class="h5 fw-semibold mb-2">Public ICT Services</h3>
            <p class="text-muted mb-3">
              Walk-in access to computers and essential digital assistance—especially for government online services.
            </p>
            <ul class="service-bullets mb-3">
              <li>Free computer use (subject to availability)</li>
              <li>Printing / scanning support</li>
              <li>Online application & e-services assistance</li>
            </ul>
            <a class="text-decoration-none" href="<?= e(current_url_path('programs')) ?>#public-ict">
              Learn more <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 d-flex">
        <div class="card shadow-sm flex-fill home-service-card">
          <div class="card-body">
            <div class="service-icon">
              <i class="bi bi-mortarboard"></i>
            </div>
            <h3 class="h5 fw-semibold mb-2">Trainings & Workshops</h3>
            <p class="text-muted mb-3">
              Structured learning sessions that build real digital skills for school, work, and daily life.
            </p>
            <ul class="service-bullets mb-3">
              <li>Basic computer literacy & productivity tools</li>
              <li>Online safety & digital citizenship</li>
              <li>Youth ICT skills development</li>
            </ul>
            <a class="text-decoration-none" href="<?= e(current_url_path('programs')) ?>">
              See trainings <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 d-flex">
        <div class="card shadow-sm flex-fill home-service-card">
          <div class="card-body">
            <div class="service-icon">
              <i class="bi bi-people"></i>
            </div>
            <h3 class="h5 fw-semibold mb-2">Youth & Community Engagement</h3>
            <p class="text-muted mb-3">
              A service environment for internships, volunteering, and outreach to underserved communities.
            </p>
            <ul class="service-bullets mb-3">
              <li>Internship placement & mentorship exposure</li>
              <li>Community ICT outreach activities</li>
              <li>Support to LYDO / CSWDO youth programs</li>
            </ul>
            <a class="text-decoration-none" href="<?= e(current_url_path('internship')) ?>">
              Internship program <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- How to Avail -->
  <section class="mb-5">
    <div class="card shadow-sm home-steps">
      <div class="card-body">
        <div class="row g-3 align-items-center">
          <div class="col-lg-4">
            <h2 class="h5 fw-bold mb-1">How to avail ICTC services</h2>
            <div class="text-muted small">
              Simple steps to help us serve you faster and better.
            </div>
          </div>

          <div class="col-lg-8">
            <div class="row g-2">
              <div class="col-md-4">
                <div class="step-item">
                  <div class="step-num">1</div>
                  <div>
                    <div class="fw-semibold">Visit the ICTC</div>
                    <div class="text-muted small">Talisay City Hall • during office hours</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="step-item">
                  <div class="step-num">2</div>
                  <div>
                    <div class="fw-semibold">Register / Log</div>
                    <div class="text-muted small">Short log-in for usage monitoring</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="step-item">
                  <div class="step-num">3</div>
                  <div>
                    <div class="fw-semibold">Get Assisted</div>
                    <div class="text-muted small">Staff guidance for e-services & documents</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-3 d-flex gap-3 flex-wrap small text-muted">
              <span><i class="bi bi-card-checklist me-1"></i>Bring a valid ID when applicable</span>
              <span><i class="bi bi-printer me-1"></i>Printing/scanning subject to policy</span>
              <span><i class="bi bi-shield-check me-1"></i>Privacy and proper-use guidelines apply</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Latest Updates -->
  <section>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <h2 class="h4 fw-bold mb-0">Latest Updates</h2>
      <a class="btn btn-outline-primary btn-sm" href="<?= e(current_url_path('news')) ?>">View all</a>
    </div>

    <?php if (empty($news)): ?>
      <div class="alert alert-secondary mb-0">No updates yet.</div>
    <?php else: ?>
      <div class="row g-3 align-items-stretch">
        <?php foreach ($news as $item): ?>
          <?php
            $href = url_for_news($item['id'], $item['slug']);
            $img = normalize_image_path((string)($item['image'] ?? ''));
            $bg  = $img !== '' ? url($img) : '';
          ?>
          <div class="col-lg-6 d-flex">
            <a class="news-card-link flex-fill d-flex" href="<?= e($href) ?>">
              <div class="card shadow-sm news-card flex-fill">
                <?php if ($bg !== ''): ?>
                  <div class="news-thumb" style="background-image:url('<?= e($bg) ?>')"></div>
                <?php else: ?>
                  <div class="news-thumb news-thumb-empty"></div>
                <?php endif; ?>

                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-start gap-2">
                    <span class="badge text-bg-primary"><?= e($item['category']) ?></span>
                    <span class="text-muted small"><?= e($item['date']) ?></span>
                  </div>

                  <h3 class="h5 fw-semibold mt-2 mb-2 news-title"><?= e($item['title']) ?></h3>
                  <p class="text-muted mb-0 news-summary"><?= e((string)$item['summary']) ?></p>

                  <div class="small mt-2 text-muted news-footer">
                    Read full article <i class="bi bi-arrow-right"></i>
                  </div>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

</main>