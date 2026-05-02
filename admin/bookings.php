<?php
require_once 'includes/auth_guard.php';
$pageTitle = 'Manage Bookings';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['new_status'])) {
    $allowed = ['confirmed','cancelled','pending'];
    if (in_array($_POST['new_status'], $allowed)) {
        $pdo->prepare("UPDATE bookings SET status=? WHERE id=?")
            ->execute([$_POST['new_status'], (int)$_POST['booking_id']]);
    }
    if (isset($_POST['payment_status'])) {
        $pAllowed = ['paid','unpaid','refunded'];
        if (in_array($_POST['payment_status'], $pAllowed)) {
            $pdo->prepare("UPDATE bookings SET payment_status=? WHERE id=?")
                ->execute([$_POST['payment_status'], (int)$_POST['booking_id']]);
        }
    }
    header('Location: bookings.php?msg=updated');
    exit;
}

// Filters
$statusFilter = $_GET['status'] ?? '';
$search       = trim($_GET['q'] ?? '');
$where  = ['1=1'];
$params = [];

if ($statusFilter) { $where[] = 'b.status = ?'; $params[] = $statusFilter; }
if ($search) {
    $where[] = '(u.name LIKE ? OR u.email LIKE ? OR p.title LIKE ?)';
    $params = array_merge($params, ["%$search%", "%$search%", "%$search%"]);
}

$whereSQL = implode(' AND ', $where);
$bookings = $pdo->prepare("
    SELECT b.*, u.name AS user_name, u.email AS user_email, u.phone AS user_phone,
           p.title AS pkg_title, p.destination
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN packages p ON b.package_id = p.id
    WHERE $whereSQL
    ORDER BY b.created_at DESC
");
$bookings->execute($params);
$bookings = $bookings->fetchAll();

$counts = $pdo->query("SELECT status, COUNT(*) as c FROM bookings GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bookings – Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
<?php include 'includes/sidebar.php'; ?>
<div class="admin-main">
  <?php include 'includes/topbar.php'; ?>
  <div class="admin-content">

    <?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success">Booking updated successfully.</div>
    <?php endif; ?>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
      <a href="bookings.php" class="filter-tab <?= !$statusFilter?'active':'' ?>">All <span class="tab-count"><?= array_sum($counts) ?></span></a>
      <a href="bookings.php?status=pending"   class="filter-tab <?= $statusFilter=='pending'?'active':'' ?>">Pending <span class="tab-count"><?= $counts['pending'] ?? 0 ?></span></a>
      <a href="bookings.php?status=confirmed" class="filter-tab <?= $statusFilter=='confirmed'?'active':'' ?>">Confirmed <span class="tab-count"><?= $counts['confirmed'] ?? 0 ?></span></a>
      <a href="bookings.php?status=cancelled" class="filter-tab <?= $statusFilter=='cancelled'?'active':'' ?>">Cancelled <span class="tab-count"><?= $counts['cancelled'] ?? 0 ?></span></a>
    </div>

    <!-- Search -->
    <form method="GET" class="admin-search-form">
      <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by user, email, package…">
      <button type="submit" class="btn-sm">Search</button>
    </form>

    <div class="admin-card">
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>#ID</th>
              <th>User</th>
              <th>Package</th>
              <th>Travel Date</th>
              <th>Pax</th>
              <th>Amount</th>
              <th>Booking Status</th>
              <th>Payment</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($bookings)): ?>
            <tr><td colspan="9" style="text-align:center;padding:3rem;color:#888">No bookings found.</td></tr>
            <?php endif; ?>
            <?php foreach($bookings as $b): ?>
            <tr>
              <td>#<?= $b['id'] ?></td>
              <td>
                <strong><?= htmlspecialchars($b['user_name']) ?></strong><br>
                <small><?= htmlspecialchars($b['user_email']) ?></small><br>
                <small><?= htmlspecialchars($b['user_phone'] ?? '') ?></small>
              </td>
              <td>
                <?= htmlspecialchars($b['pkg_title']) ?><br>
                <small>📍 <?= htmlspecialchars($b['destination']) ?></small>
              </td>
              <td><?= date('d M Y', strtotime($b['travel_date'])) ?></td>
              <td><?= $b['adults'] ?>A / <?= $b['children'] ?>C</td>
              <td><strong>₹<?= number_format($b['total_amount']) ?></strong></td>
              <td><span class="badge badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
              <td><span class="badge badge-pay-<?= $b['payment_status'] ?>"><?= ucfirst($b['payment_status']) ?></span></td>
              <td>
                <button class="btn-sm" onclick="openModal(<?= htmlspecialchars(json_encode($b)) ?>)">Manage</button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Manage Modal -->
<div class="modal-backdrop" id="modalBackdrop">
  <div class="modal">
    <div class="modal-header">
      <h3>Manage Booking <span id="modal-id"></span></h3>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <form method="POST" class="modal-form">
      <input type="hidden" name="booking_id" id="modal-bid">
      <div class="form-group">
        <label>Booking Status</label>
        <select name="new_status" id="modal-status">
          <option value="pending">Pending</option>
          <option value="confirmed">Confirmed</option>
          <option value="cancelled">Cancelled</option>
        </select>
      </div>
      <div class="form-group">
        <label>Payment Status</label>
        <select name="payment_status" id="modal-pay">
          <option value="unpaid">Unpaid</option>
          <option value="paid">Paid</option>
          <option value="refunded">Refunded</option>
        </select>
      </div>
      <button type="submit" class="btn-auth">Update Booking</button>
    </form>
  </div>
</div>

<script>
function openModal(b) {
    document.getElementById('modal-id').textContent = '#' + b.id;
    document.getElementById('modal-bid').value   = b.id;
    document.getElementById('modal-status').value = b.status;
    document.getElementById('modal-pay').value    = b.payment_status;
    document.getElementById('modalBackdrop').classList.add('active');
}
function closeModal() {
    document.getElementById('modalBackdrop').classList.remove('active');
}
document.getElementById('modalBackdrop').addEventListener('click', function(e){
    if(e.target === this) closeModal();
});
</script>
<script src="../assets/js/admin.js"></script>
</body>
</html>
