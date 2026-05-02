<?php
require_once 'includes/auth_guard.php';
$pageTitle = 'Dashboard';

// Stats
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalPackages = $pdo->query("SELECT COUNT(*) FROM packages WHERE status='active'")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalRevenue  = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM bookings WHERE status='confirmed'")->fetchColumn();
$pendingBooks  = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();

// Recent bookings
$recentBookings = $pdo->query("
    SELECT b.*, u.name AS user_name, p.title AS pkg_title
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN packages p ON b.package_id = p.id
    ORDER BY b.created_at DESC LIMIT 8
")->fetchAll();

// Monthly booking data
$monthlyData = $pdo->query("
    SELECT DATE_FORMAT(created_at,'%b') AS mo, COUNT(*) AS cnt, COALESCE(SUM(total_amount),0) AS rev
    FROM bookings
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(created_at,'%Y-%m')
    ORDER BY DATE_FORMAT(created_at,'%Y-%m') ASC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard – Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">

</head>
<body class="admin-body">

<?php include 'includes/sidebar.php'; ?>

<div class="admin-main">

  <?php include 'includes/topbar.php'; ?>

  <div class="admin-content">

    <!-- Stat Cards -->
    <div class="stat-cards">

      <div class="stat-card accent-blue">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
          <p>Total Users</p>
          <h3><?= $totalUsers ?></h3>
        </div>
      </div>

      <div class="stat-card accent-green">
        <div class="stat-icon">🗺</div>
        <div class="stat-info">
          <p>Active Packages</p>
          <h3><?= $totalPackages ?></h3>
        </div>
      </div>

      <div class="stat-card accent-amber">
        <div class="stat-icon">📋</div>
        <div class="stat-info">
          <p>Total Bookings</p>
          <h3><?= $totalBookings ?></h3>
          <?php if($pendingBooks): ?>
            <span class="stat-note"><?= $pendingBooks ?> pending</span>
          <?php endif; ?>
        </div>
      </div>

      <div class="stat-card accent-purple">
        <div class="stat-icon">💰</div>
        <div class="stat-info">
          <p>Confirmed Revenue</p>
          <h3>₹<?= number_format($totalRevenue) ?></h3>
        </div>
      </div>

    </div>

    <!-- Alerts -->
    <div class="alert-row">
      <?php if($pendingBooks): ?>
        <a href="bookings.php?status=pending" class="alert-pill amber">
          ⚠ <?= $pendingBooks ?> booking<?= $pendingBooks>1?'s':'' ?> awaiting approval
        </a>
      <?php endif; ?>
    </div>

    <div class="dashboard-grid">

      <!-- Recent Bookings -->
      <div class="admin-card wide">
        <div class="card-header">
          <h3>Recent Bookings</h3>
          <a href="bookings.php" class="view-all-sm">View All →</a>
        </div>

        <div class="table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>#</th>
                <th>User</th>
                <th>Package</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <?php foreach($recentBookings as $b): ?>
              <tr>
                <td><?= $b['id'] ?></td>
                <td><?= htmlspecialchars($b['user_name']) ?></td>
                <td><?= htmlspecialchars(substr($b['pkg_title'],0,28)) ?>…</td>
                <td><?= date('d M Y', strtotime($b['travel_date'])) ?></td>
                <td>₹<?= number_format($b['total_amount']) ?></td>
                <td>
                  <span class="badge badge-<?= $b['status'] ?>">
                    <?= ucfirst($b['status']) ?>
                  </span>
                </td>
                <td>
                  <a href="bookings.php?id=<?= $b['id'] ?>" class="btn-sm">Manage</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>

          </table>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="admin-card">
        <div class="card-header">
          <h3>Quick Actions</h3>
        </div>

        <div class="quick-actions">
          <a href="packages.php?action=add" class="quick-action-btn">
            <span>➕</span><p>Add Package</p>
          </a>

          <a href="bookings.php" class="quick-action-btn">
            <span>📋</span><p>Bookings</p>
          </a>

          <a href="users.php" class="quick-action-btn">
            <span>👥</span><p>Users</p>
          </a>

          <a href="categories.php" class="quick-action-btn">
            <span>🏷</span><p>Categories</p>
          </a>

          <a href="../index.php" class="quick-action-btn">
            <span>🌐</span><p>View Site</p>
          </a>
        </div>
      </div>

    </div>

  </div>
</div>

<script src="../assets/js/admin.js"></script>

</body>
</html>