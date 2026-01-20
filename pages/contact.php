<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$errors = [];
$success = false;

$name = (string)($_POST['name'] ?? '');
$email = (string)($_POST['email'] ?? '');
$subject = (string)($_POST['subject'] ?? '');
$message = (string)($_POST['message'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf'] ?? null)) {
        $errors[] = 'Security check failed. Please refresh and try again.';
    }

    $name = trim($name);
    $email = trim($email);
    $subject = trim($subject);
    $message = trim($message);

    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($subject === '') $errors[] = 'Subject is required.';
    if ($message === '') $errors[] = 'Message is required.';

    if (empty($errors)) {
        $payload = [
            'ts' => date('c'),
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message,
            'ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
            'ua' => (string)($_SERVER['HTTP_USER_AGENT'] ?? ''),
        ];

        $success = append_inquiry($payload);
        if (!$success) {
            $errors[] = 'Unable to save your inquiry right now. Please try again later.';
        } else {
            $name = $email = $subject = $message = '';
        }
    }
}
?>
<main id="main" class="container py-5">
    <h1 class="h3 fw-bold mb-4">Contact Us</h1>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-3">Office Details</h2>
                    <div class="mb-2"><span class="text-muted">Address:</span><br><?= e(OFFICE_ADDRESS) ?></div>
                    <div class="mb-2"><span class="text-muted">Tel:</span> <?= e(CONTACT_NUMBER) ?></div>
                    <div class="mb-2"><span class="text-muted">Mobile:</span> <?= e(MOBILE_NUMBER) ?></div>
                    <div class="mb-2"><span class="text-muted">Email:</span> <a href="mailto:<?= e(EMAIL_ADDRESS) ?>"><?= e(EMAIL_ADDRESS) ?></a></div>
                    <div class="mb-0"><span class="text-muted">Office Hours:</span> <?= e(OFFICE_HOURS) ?></div>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-3">Location Map</h2>
                    <div class="ratio ratio-4x3 rounded overflow-hidden">
                        <iframe src="<?= e(MAP_EMBED_URL) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-3">Send an Inquiry</h2>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= e($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            Thank you! Your message has been recorded. We will respond as soon as possible.
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= e(current_url_path('contact')) ?>" novalidate>
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                        <div class="mb-3">
                            <label class="form-label" for="name">Full Name</label>
                            <input class="form-control" id="name" name="name" value="<?= e($name) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control" id="email" name="email" type="email" value="<?= e($email) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="subject">Subject</label>
                            <input class="form-control" id="subject" name="subject" value="<?= e($subject) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="message">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required><?= e($message) ?></textarea>
                        </div>

                        <button class="btn btn-primary" type="submit">Submit</button>
                        <p class="text-muted small mt-2 mb-0">
                            This form saves inquiries to a server log file. If you want email sending later, we can add PHPMailer/SMTP.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>