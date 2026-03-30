<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'contact';
$pageTitle = 'Contact Us';

$formSuccess = false;
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $formError = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Please enter a valid email address.';
    } else {
        $saved = saveMessage([
            'name'    => $name,
            'email'   => $email,
            'subject' => $subject,
            'message' => $message
        ]);
        $formSuccess = $saved;
        if (!$saved) {
            $formError = 'Something went wrong. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Contact <span class="text-gradient">Us</span></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= baseUrl() ?>">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding" style="padding-top: 0;">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6 fade-in-up">
                <div class="contact-info-card">
                    <div class="icon-wrap">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h6>Our Location</h6>
                    <p>123 Innovation Drive<br>Silicon Valley, CA 94000</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in-up">
                <div class="contact-info-card">
                    <div class="icon-wrap">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h6>Email Us</h6>
                    <p>support@novatech.com<br>sales@novatech.com</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in-up">
                <div class="contact-info-card">
                    <div class="icon-wrap">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <h6>Call Us</h6>
                    <p>+1 (555) 123-4567<br>Mon-Fri: 9am - 6pm</p>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <div class="col-lg-7 fade-in-up">
                <div class="glass-card p-4">
                    <h3 class="mb-1">Send Us a Message</h3>
                    <p style="color: var(--text-secondary); margin-bottom: 2rem;">
                        Have a question or feedback? We'd love to hear from you.
                    </p>

                    <?php if ($formSuccess): ?>
                    <div class="alert" style="background: rgba(0, 230, 118, 0.1); border: 1px solid var(--success); color: var(--success); border-radius: var(--radius-md); padding: 1rem;">
                        <i class="bi bi-check-circle-fill me-2"></i> Thank you! Your message has been sent successfully. We'll get back to you soon.
                    </div>
                    <?php endif; ?>

                    <?php if ($formError): ?>
                    <div class="alert" style="background: rgba(255, 82, 82, 0.1); border: 1px solid var(--danger); color: var(--danger); border-radius: var(--radius-md); padding: 1rem;">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> <?= $formError ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="nova-form needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactName" class="form-label">Your Name *</label>
                                <input type="text" class="form-control" id="contactName" name="name" 
                                       placeholder="John Doe" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="contactEmail" class="form-label">Your Email *</label>
                                <input type="email" class="form-control" id="contactEmail" name="email" 
                                       placeholder="john@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-12">
                                <label for="contactSubject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="contactSubject" name="subject" 
                                       placeholder="How can we help?">
                            </div>
                            <div class="col-12">
                                <label for="contactMessage" class="form-label">Message *</label>
                                <textarea class="form-control" id="contactMessage" name="message" rows="5" 
                                          placeholder="Tell us more about your inquiry..." required></textarea>
                                <div class="invalid-feedback">Please enter your message.</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-nova btn-primary-nova">
                                    <i class="bi bi-send"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5 fade-in-up">
                <div class="glass-card overflow-hidden" style="height: 100%; min-height: 400px;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3168.639!2d-122.0842!3d37.4220!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzfCsDI1JzE5LjIiTiAxMjLCsDA1JzAzLjEiVw!5e0!3m2!1sen!2sus!4v1234567890" 
                        width="100%" 
                        height="100%" 
                        style="border:0; min-height: 400px; filter: brightness(0.8) contrast(1.1) saturate(0.8);" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
