<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$msg = '';
$errors = [];

$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$_SESSION['user_id']]);
$user = $user->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $newPass = $_POST['new_password'] ?? '';
    $curPass = $_POST['current_password'] ?? '';

    if (!$name) $errors[] = 'Name is required.';

    if ($newPass) {
        if (!password_verify($curPass, $user['password'])) {
            $errors[] = 'Current password is incorrect.';
        } elseif (strlen($newPass) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        }
    }

    if (!$errors) {
        if ($newPass) {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET name=?,phone=?,address=?,password=? WHERE id=?")
                ->execute([$name, $phone, $address, $hash, $_SESSION['user_id']]);
        } else {
            $pdo->prepare("UPDATE users SET name=?,phone=?,address=? WHERE id=?")
                ->execute([$name, $phone, $address, $_SESSION['user_id']]);
        }
        $_SESSION['user_name'] = $name;
        $msg = 'Profile updated successfully!';
        $user['name']    = $name;
        $user['phone']   = $phone;
        $user['address'] = $address;
    }
}

// Booking stats
$stats = $pdo->prepare("SELECT status, COUNT(*) as cnt FROM bookings WHERE user_id=? GROUP BY status");
$stats->execute([$_SESSION['user_id']]);
$bookingStats = [];
foreach($stats as $row) $bookingStats[$row['status']] = $row['cnt'];
$totalBookings = array_sum($bookingStats);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile – Travel.com</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-banner short">
  <div class="page-banner-overlay"></div>
  <div class="page-banner-content container">
    <h1>My Profile</h1>
  </div>
</div>

<section class="section">
  <div class="container profile-layout">

    <!-- Left: Avatar + Stats -->
    <div class="profile-sidebar">
      <div class="profile-avatar-card">
        <div class="profile-avatar-big"><?= strtoupper(substr($user['name'],0,1)) ?></div>
        <h3><?= htmlspecialchars($user['name']) ?></h3>
        <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
        <span class="profile-role"><?= ucfirst($user['role']) ?></span>
      </div>
      <div class="profile-stats-card">
        <h4>Booking Summary</h4>
        <div class="profile-stat"><span>Total Bookings</span><strong><?= $totalBookings ?></strong></div>
        <div class="profile-stat"><span>Confirmed</span><strong style="color:#10b981"><?= $bookingStats['confirmed'] ?? 0 ?></strong></div>
        <div class="profile-stat"><span>Pending</span><strong style="color:#f59e0b"><?= $bookingStats['pending'] ?? 0 ?></strong></div>
        <div class="profile-stat"><span>Cancelled</span><strong style="color:#ef4444"><?= $bookingStats['cancelled'] ?? 0 ?></strong></div>
        <a href="my_bookings.php" class="btn-outline" style="margin-top:1rem;display:block;text-align:center">View All Bookings</a>
      </div>
    </div>

    <!-- Right: Edit Form -->
    <div class="profile-main">
      <div class="detail-card">
        <h2>Edit Profile</h2>

        <?php if($msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        <?php if($errors): ?>
        <div class="alert alert-error">
          <?php foreach($errors as $e): ?><p>⚠ <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
          <div class="form-row">
            <div class="form-group">
              <label>Full Name *</label>
              <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="form-group">
              <label>Phone</label>
              <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>
          </div>
          <div class="form-group">
            <label>Email (cannot be changed)</label>
            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
          </div>
          <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
          </div>

          <h3 class="form-section-title" style="margin-top:2rem">Change Password <small>(leave blank to keep current)</small></h3>
          <div class="form-row">
            <div class="form-group">
              <label>Current Password</label>
              <input type="password" name="current_password" placeholder="Current password">
            </div>
            <div class="form-group">
              <label>New Password</label>
              <input type="password" name="new_password" placeholder="Min. 6 characters">
            </div>
          </div>

          <button type="submit" class="btn-auth">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
