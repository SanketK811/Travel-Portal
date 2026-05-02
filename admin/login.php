<?php
session_start();
require_once '../config/db.php';

if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'admin') {
    header('Location: dashboard.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND role='admin' AND is_blocked=0");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['user_id']   = $admin['id'];
        $_SESSION['user_name'] = $admin['name'];
        $_SESSION['user_role'] = 'admin';
        header('Location: dashboard.php'); exit;
    } else {
        $error = 'Invalid credentials or insufficient permissions.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login – Wanderlust</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body style="background:#0f1117;min-height:100vh;display:flex;align-items:center;justify-content:center">
<div class="auth-box" style="max-width:420px;width:100%;margin:auto">
  <div style="text-align:center;margin-bottom:2rem">
    <a href="../index.php" class="nav-brand" style="justify-content:center;font-size:1.6rem"><span class="brand-icon">✦</span>Wanderlust</a>
    <p style="color:#888;margin-top:.5rem">Administration Panel</p>
  </div>
  <?php if($error): ?><div class="alert alert-error"><p>⚠ <?= htmlspecialchars($error) ?></p></div><?php endif; ?>
  <form method="POST" class="auth-form">
    <div class="form-group">
      <label>Admin Email</label>
      <input type="email" name="email" value="<?= htmlspecialchars($_POST['email']??'') ?>" placeholder="admin@wanderlust.com" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="Password" required>
    </div>
    <button type="submit" class="btn-auth">Access Admin Panel</button>
  </form>
  <p style="text-align:center;margin-top:1.5rem"><a href="../index.php" style="color:#888;font-size:.9rem">← Back to Site</a></p>
</div>
</body>
</html>
