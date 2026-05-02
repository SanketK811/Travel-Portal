<?php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_blocked = 0");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            $redirect = ($user['role'] === 'admin') ? 'admin/dashboard.php' : 'index.php';
            header("Location: $redirect");
            exit;
        } else {
            $error = 'Invalid email/password, or your account is blocked.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login –  Travel.com</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<?php include 'includes/navbar.php'; ?>

<section class="auth-section">
  <div class="auth-left">
    <img src="https://img.freepik.com/free-vector/vacation-holidays-background-with-realistic-globe-suitcase-photo-camera_1284-10476.jpg" alt="Travel">
    <div class="auth-left-overlay">
      <h2>"The world is a book. Those who do not travel read only one page."</h2>
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
      <p class="auth-tag">✦ Welcome Back</p>
      <h1 class="auth-title">Sign In</h1>
      <p class="auth-sub">New here? <a href="register.php">Create an account</a></p>

      <?php if($error): ?>
      <div class="alert alert-error"><p>⚠ <?= htmlspecialchars($error) ?></p></div>
      <?php endif; ?>

      <form method="POST" class="auth-form">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="you@example.com" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="Your password" required>
        </div>
        <button type="submit" class="btn-auth">Sign In</button>
      </form>

      <div class="demo-creds">
        <p><strong>Demo Credentials</strong></p>
        <p>Admin: admin123@gmail.com / password</p>
        <p>User: sanket@example.com / password</p>
      </div>
    </div>
  </div>
</section>
<script src="assets/js/main.js"></script>
</body>
</html>
