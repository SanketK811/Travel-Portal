<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle cancellation
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $stmt = $pdo->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND user_id=? AND status='pending'");
    $stmt->execute([$_GET['cancel'], $_SESSION['user_id']]);
    header('Location: my_bookings.php?msg=cancelled');
    exit;
}

$stmt = $pdo->prepare("
    SELECT b.*, p.title AS pkg_title, p.destination, p.image, p.duration
    FROM bookings b
    JOIN packages p ON b.package_id = p.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

$statusColors = ['pending'=>'#f59e0b','confirmed'=>'#10b981','cancelled'=>'#ef4444'];
$payColors    = ['unpaid'=>'#f59e0b','paid'=>'#10b981','refunded'=>'#6b7280'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings – Travel.com</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-banner short">
  <div class="page-banner-overlay"></div>
  <div class="page-banner-content container">
    <h1>My Bookings</h1>
    <p>Track and manage your travel bookings</p>
  </div>
</div>

<section class="section">
  <div class="container">
    <?php if(isset($_GET['msg']) && $_GET['msg'] === 'cancelled'): ?>
    <div class="alert alert-success">Booking cancelled successfully.</div>
    <?php endif; ?>

    <?php if(empty($bookings)): ?>
    <div class="empty-state">
      <span class="empty-icon">🗺</span>
      <h3>No bookings yet</h3>
      <p>You haven't booked any tours. <a href="packages.php">Explore packages</a> to plan your adventure!</p>
    </div>
    <?php else: ?>

    <div class="bookings-list">
      <?php foreach($bookings as $b): ?>
      <div class="booking-item">
        <div class="booking-img">
          <img src="assets/images/packages/<?= htmlspecialchars($b['image']) ?>" alt="" onerror="this.src='assets/images/packages/default.jpg'">
        </div>
        <div class="booking-details">
          <h3><?= htmlspecialchars($b['pkg_title']) ?></h3>
          <p class="pkg-dest">📍 <?= htmlspecialchars($b['destination']) ?> &nbsp;|&nbsp; ⏱ <?= $b['duration'] ?> Days</p>
          <div class="booking-meta">
            <span>🗓 Travel Date: <strong><?= date('d M Y', strtotime($b['travel_date'])) ?></strong></span>
            <span>👥 <?= $b['adults'] ?> Adults<?= $b['children'] ? ', '.$b['children'].' Children' : '' ?></span>
            <span>💰 Total: <strong>₹<?= number_format($b['total_amount']) ?></strong></span>
            <span>📅 Booked: <?= date('d M Y', strtotime($b['created_at'])) ?></span>
          </div>
        </div>
        <div class="booking-status">
          <span class="status-badge" style="background:<?= $statusColors[$b['status']] ?>20;color:<?= $statusColors[$b['status']] ?>">
            <?= ucfirst($b['status']) ?>
          </span>
          <span class="status-badge" style="background:<?= $payColors[$b['payment_status']] ?>20;color:<?= $payColors[$b['payment_status']] ?>">
            <?= ucfirst($b['payment_status']) ?>
          </span>
          <div class="booking-actions">
            <a href="package_details.php?id=<?= $b['package_id'] ?>" class="btn-sm">View Package</a>
            <?php if($b['status'] === 'pending'): ?>
            <a href="my_bookings.php?cancel=<?= $b['id'] ?>"
               class="btn-sm btn-danger"
               onclick="return confirm('Cancel this booking?')">Cancel</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
