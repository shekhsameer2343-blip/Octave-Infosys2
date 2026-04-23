<?php
// contact.php — Contact form with PHP handling (Tasks 4 & 5)

// ---- Initialize variables ----
$name    = '';
$email   = '';
$phone   = '';
$service = '';
$message = '';
$errors  = [];
$success = false;
$submitted_data = [];

// ---- Process POST form (Task 4 & 5) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize & capture $_POST values (Task 4)
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $service = trim($_POST['service'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Basic validation — check empty fields (Task 5)
    if (empty($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }

    if (empty($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (empty($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Message must be at least 10 characters.';
    }

    // If no errors — success (Task 4: capture & display)
    if (empty($errors)) {
        $success = true;
        $submitted_data = [
            'Name'    => htmlspecialchars($name),
            'Email'   => htmlspecialchars($email),
            'Phone'   => htmlspecialchars($phone) ?: 'Not provided',
            'Service' => htmlspecialchars($service) ?: 'Not specified',
            'Message' => htmlspecialchars($message),
        ];
        // Reset fields after success
        $name = $email = $phone = $service = $message = '';
    }
}

include 'header.php';
?>

<main>
    <!-- Page Hero -->
    <section class="page-hero py-5 mt-5">
        <div class="container pt-4">
            <div class="row justify-content-center text-center">
                <div class="col-lg-7">
                    <p><span class="section-label">Reach Out</span></p>
                    <h1 class="section-title mb-3">Get in Touch</h1>
                    <p class="hero__subtitle mb-0">
                        Have a project in mind? Let's talk. Fill in the form and our team
                        will get back to you within 24 hours.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5">
        <div class="container pb-5">
            <div class="row g-5 justify-content-center">

                <!-- ---- LEFT: Contact Info ---- -->
                <div class="col-lg-4">
                    <div class="contact-info-card h-100 p-4">
                        <h3 class="contact-info-card__title mb-4">Contact Details</h3>

                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div class="footer__contact-icon flex-shrink-0">📍</div>
                            <div class="footer__contact-text">
                                <strong>Address</strong>
                                Shop No. 8, Zaver Road,<br>Mulund West, Mumbai — 400080
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div class="footer__contact-icon flex-shrink-0">📞</div>
                            <div class="footer__contact-text">
                                <strong>Phone</strong>
                                +91 22 2560 0000
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div class="footer__contact-icon flex-shrink-0">✉️</div>
                            <div class="footer__contact-text">
                                <strong>Email</strong>
                                info@octaveinfosys.com
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="footer__contact-icon flex-shrink-0">🕐</div>
                            <div class="footer__contact-text">
                                <strong>Working Hours</strong>
                                Mon – Sat: 10:00 AM – 7:00 PM
                            </div>
                        </div>

                        <hr class="my-4 border-white border-opacity-10">

                        <h4 class="footer__col-title mb-3">Follow Us</h4>
                        <div class="d-flex gap-2">
                            <a class="footer__social-btn" href="#" aria-label="LinkedIn">in</a>
                            <a class="footer__social-btn" href="#" aria-label="Twitter">𝕏</a>
                            <a class="footer__social-btn" href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a class="footer__social-btn" href="#" aria-label="Facebook">f</a>
                        </div>
                    </div>
                </div>

                <!-- ---- RIGHT: Contact Form ---- -->
                <div class="col-lg-7">

                    <!-- SUCCESS MESSAGE (Task 4 — print on screen) -->
                    <?php if ($success): ?>
                    <div class="form-success-card p-4 mb-4">
                        <div class="text-center mb-4">
                            <div class="success-icon mx-auto mb-3">✅</div>
                            <h3 class="form-success-card__title">Message Sent Successfully!</h3>
                            <p class="form-success-card__sub">Thank you for reaching out. We'll get back to you within 24 hours.</p>
                        </div>

                        <!-- Display captured form data (Task 4) -->
                        <div class="submitted-data-block p-3">
                            <p class="submitted-data-block__title mb-3">📋 Here's what we received:</p>
                            <?php foreach ($submitted_data as $field => $value): ?>
                            <div class="submitted-row d-flex gap-3 mb-2">
                                <span class="submitted-row__label"><?= $field ?>:</span>
                                <span class="submitted-row__value"><?= $value ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="text-center mt-4">
                            <a href="contact.php" class="btn btn-primary-custom btn-sm-custom">Send Another Message</a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- CONTACT FORM -->
                    <?php if (!$success): ?>
                    <div class="contact-form-card p-4 p-md-5">
                        <h3 class="contact-form-card__title mb-1">Send Us a Message</h3>
                        <p class="contact-form-card__sub mb-4">We'll respond within 24 hours on business days.</p>

                        <!-- General error banner -->
                        <?php if (!empty($errors)): ?>
                        <div class="alert-custom alert-custom--error d-flex align-items-center gap-2 mb-4" role="alert">
                            <span>⚠️</span>
                            <span>Please fix the errors below and try again.</span>
                        </div>
                        <?php endif; ?>

                        <!-- POST form (Task 4) -->
                        <form method="POST" action="contact.php" novalidate>

                            <!-- Row 1: Name + Email -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="name">Full Name <span class="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        class="form-input-custom <?= isset($errors['name']) ? 'form-input-custom--error' : '' ?>"
                                        placeholder="e.g. Rajesh Mehta"
                                        value="<?= htmlspecialchars($name) ?>"
                                        autocomplete="name">
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="form-error-msg mt-1">⚠ <?= $errors['name'] ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="email">Email Address <span class="text-danger">*</span></label>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        class="form-input-custom <?= isset($errors['email']) ? 'form-input-custom--error' : '' ?>"
                                        placeholder="you@company.com"
                                        value="<?= htmlspecialchars($email) ?>"
                                        autocomplete="email">
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="form-error-msg mt-1">⚠ <?= $errors['email'] ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Row 2: Phone + Service -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="phone">Phone Number</label>
                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        class="form-input-custom"
                                        placeholder="+91 98765 43210"
                                        value="<?= htmlspecialchars($phone) ?>"
                                        autocomplete="tel">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-custom" for="service">Service Interested In</label>
                                    <select id="service" name="service" class="form-input-custom">
                                        <option value="" <?= empty($service) ? 'selected' : '' ?>>Select a service...</option>
                                        <option value="Software Development"    <?= $service === 'Software Development'    ? 'selected' : '' ?>>Software Development</option>
                                        <option value="Digital Marketing"       <?= $service === 'Digital Marketing'       ? 'selected' : '' ?>>Digital Marketing</option>
                                        <option value="IT Consultancy"          <?= $service === 'IT Consultancy'          ? 'selected' : '' ?>>IT Consultancy</option>
                                        <option value="Web Development"         <?= $service === 'Web Development'         ? 'selected' : '' ?>>Web Development</option>
                                        <option value="Mobile App Development"  <?= $service === 'Mobile App Development'  ? 'selected' : '' ?>>Mobile App Development</option>
                                        <option value="Cloud Solutions"         <?= $service === 'Cloud Solutions'         ? 'selected' : '' ?>>Cloud Solutions</option>
                                        <option value="Other"                   <?= $service === 'Other'                   ? 'selected' : '' ?>>Other</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="mb-4">
                                <label class="form-label-custom" for="message">Message <span class="text-danger">*</span></label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="5"
                                    class="form-input-custom <?= isset($errors['message']) ? 'form-input-custom--error' : '' ?>"
                                    placeholder="Tell us about your project, requirements, or any questions..."><?= htmlspecialchars($message) ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <div class="form-error-msg mt-1">⚠ <?= $errors['message'] ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-primary-custom w-100">
                                Send Message
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ms-2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            </button>

                        </form>
                    </div>
                    <?php endif; ?>

                </div>
            </div><!-- /row -->
        </div>
    </section>

</main>

<?php include 'footer.php'; ?>
