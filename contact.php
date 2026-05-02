<?php
session_start();
require_once 'config/db.php';

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name)                                     $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (!$message)                                  $errors[] = 'Message cannot be empty.';

    if (!$errors) {
        $pdo->prepare("INSERT INTO enquiries (name,email,phone,subject,message) VALUES (?,?,?,?,?)")
            ->execute([$name, $email, $phone, $subject, $message]);
        $success = true;
    }
}

$prefill_name  = $_SESSION['user_name']  ?? '';
$prefill_email = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us – Travel.com</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-banner short">
  <div class="page-banner-overlay"></div>
  <div class="page-banner-content container">
    <h1>Contact & Enquiry</h1>
    <p>We'd love to help you plan your perfect journey</p>
  </div>
</div>

<section class="section">
  <div class="container contact-layout">

    <!-- Info -->
    <div class="contact-info-panel">
      <h2>Get In Touch</h2>
      <p>Reach out to our team of travel experts for any queries, custom packages, or group bookings.</p>
      <div class="info-items">
        <div class="info-item"><span class="info-icon">📍</span><div><strong>Office</strong><p>123 Travel Lane, Ichalkaranji, Maharashtra 416115</p></div></div>
        <div class="info-item"><span class="info-icon">📞</span><div><strong>Phone</strong><p>+91 9970748675</p></div></div>
        <div class="info-item"><span class="info-icon">✉</span><div><strong>Email</strong><p>hello@travel.com</p></div></div>
        <div class="info-item"><span class="info-icon">🕐</span><div><strong>Hours</strong><p>Mon–Sat: 9 AM – 7 PM IST</p></div></div>
      </div>
    </div>

    <!-- Form -->
    <div class="contact-form-wrap">
      <?php if($success): ?>
      <div class="booking-success" style="padding:3rem">
        <div class="success-icon">✓</div>
        <h2>Enquiry Sent!</h2>
        <p>Thank you for reaching out. Our team will respond within 24 hours.</p>
        <a href="index.php" class="btn-auth" style="margin-top:1rem">Back to Home</a>
      </div>
      <?php else: ?>

      <?php if($errors): ?>
      <div class="alert alert-error">
        <?php foreach($errors as $e): ?><p>⚠ <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
      </div>
      <?php endif; ?>

      <h2>Send Us a Message</h2>
      <form method="POST" class="auth-form">
        <div class="form-row">
          <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? $prefill_name) ?>" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
          </div>
        </div>
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? $prefill_email) ?>" required>
        </div>
        <div class="form-group">
          <label>Subject</label>
          <input type="text" name="subject" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" placeholder="e.g. Group Tour Enquiry">
        </div>
        <div class="form-group">
          <label>Message *</label>
          <textarea name="message" rows="5" required placeholder="Tell us about your travel plans, dates, group size, or any questions…"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn-auth">Send Message</button>
      </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
