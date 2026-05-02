<?php
session_start();
require_once 'config/db.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name)                              $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (strlen($password) < 6)              $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)             $errors[] = 'Passwords do not match.';

    if (!$errors) {
        // Check email uniqueness
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name,email,phone,address,password) VALUES (?,?,?,?,?)");
            $stmt->execute([$name, $email, $phone, $address, $hash]);
            $success = 'Account created! You can now <a href="login.php">log in</a>.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register – Trave.com</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<?php include 'includes/navbar.php'; ?>

<section class="auth-section">
  <div class="auth-left">
    <img src="https://img.freepik.com/free-vector/vacation-holidays-background-with-realistic-globe-suitcase-photo-camera_1284-10476.jpg" alt="Travel">
    <div class="auth-left-overlay">
      <h2>"Travel is the only thing you buy that makes you richer."</h2>
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
      <p class="auth-tag">✦ Join the Community</p>
      <h1 class="auth-title">Create Account</h1>
      <p class="auth-sub">Already have an account? <a href="login.php">Sign in</a></p>

      <?php if($errors): ?>
      <div class="alert alert-error">
        <?php foreach($errors as $e): ?><p>⚠ <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php if($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
      <?php endif; ?>

      <form method="POST" class="auth-form" novalidate>
        <div class="form-row">
          <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Your full name" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="+91 00000 00000">
          </div>
        </div>
        <div class="form-group">
          <label>Email Address *</label>
          <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="you@example.com" required>
        </div>
        <div class="form-group">
          <label>Address</label>
          <input type="text" name="address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>" placeholder="City, State">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" placeholder="Min. 6 characters" required>
          </div>
          <div class="form-group">
            <label>Confirm Password *</label>
            <input type="password" name="confirm_password" placeholder="Repeat password" required>
          </div>
        </div>
        <button type="submit" class="btn-auth">Create My Account</button>
      </form>
    </div>
  </div>
</section>

<script src="assets/js/main.js"></script>
</body>
</html>
