<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pkg_id = (int)($_GET['id'] ?? $_POST['package_id'] ?? 0);
if (!$pkg_id) { header('Location: packages.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ? AND status='active'");
$stmt->execute([$pkg_id]);
$pkg = $stmt->fetch();
if (!$pkg) { header('Location: packages.php'); exit; }

$success   = false;
$booking_id = 0;
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $travel_date = $_POST['travel_date'] ?? '';
    $adults      = max(1, (int)($_POST['adults'] ?? 1));
    $children    = max(0, (int)($_POST['children'] ?? 0));
    $notes       = trim($_POST['notes'] ?? '');

    if (!$travel_date)               $errors[] = 'Please select a travel date.';
    if (strtotime($travel_date) < strtotime('today')) $errors[] = 'Travel date must be in the future.';

    if (!$errors) {
        $total = ($adults * $pkg['price_adult']) + ($children * ($pkg['price_child'] ?? 0));
        $ins = $pdo->prepare("INSERT INTO bookings (user_id,package_id,travel_date,adults,children,total_amount,notes) VALUES (?,?,?,?,?,?,?)");
        $ins->execute([$_SESSION['user_id'], $pkg_id, $travel_date, $adults, $children, $total, $notes]);
        $booking_id = $pdo->lastInsertId();
        $success = true;
    }
}

$pre_date     = $_GET['date']     ?? '';
$pre_adults   = (int)($_GET['adults']   ?? 1);
$pre_children = (int)($_GET['children'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Package – Wanderlust</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-banner short">
  <div class="page-banner-overlay"></div>
  <div class="page-banner-content container">
    <h1>Complete Your Booking</h1>
    <p><?= htmlspecialchars($pkg['title']) ?></p>
  </div>
</div>

<section class="section">
  <div class="container booking-layout">

    <?php if($success): ?>
    <div class="booking-success">
      <div class="success-icon">✓</div>
      <h2>Booking Confirmed!</h2>
      <p>Your booking <strong>#<?= $booking_id ?></strong> has been submitted successfully.</p>
      <p>Status: <span class="badge-pending">Pending Confirmation</span></p>
      <p>Our team will review and confirm within 24 hours. You'll receive details via email.</p>
      <div class="success-actions">
        <a href="my_bookings.php" class="btn-auth">View My Bookings</a>
        <a href="packages.php" class="btn-outline">Browse More</a>
      </div>
    </div>

    <?php else: ?>

    <!-- Booking Form -->
    <div class="booking-form-wrap">
      <?php if($errors): ?>
      <div class="alert alert-error">
        <?php foreach($errors as $e): ?><p>⚠ <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
      </div>
      <?php endif; ?>

      <form method="POST" class="booking-form" id="bookingForm">
        <input type="hidden" name="package_id" value="<?= $pkg_id ?>">

        <h2 class="form-section-title">Traveller Details</h2>
        <div class="form-row">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" readonly>
          </div>
          <div class="form-group">
            <label>Travel Date *</label>
            <input type="date" name="travel_date" value="<?= $pre_date ?>" min="<?= date('Y-m-d') ?>" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Number of Adults *</label>
            <input type="number" name="adults" id="adults" value="<?= $pre_adults ?>" min="1" max="20" required>
          </div>
          <div class="form-group">
            <label>Number of Children</label>
            <input type="number" name="children" id="children" value="<?= $pre_children ?>" min="0" max="20">
          </div>
        </div>
        <div class="form-group">
          <label>Special Requests / Notes</label>
          <textarea name="notes" rows="3" placeholder="Any dietary needs, accessibility requirements, or special requests…"></textarea>
        </div>

        <h2 class="form-section-title">Price Breakdown</h2>
        <div class="price-breakdown" id="priceBreakdown">
          <div class="price-row">
            <span>Adults (<span id="adultCount"><?= $pre_adults ?></span> × ₹<?= number_format($pkg['price_adult']) ?>)</span>
            <span id="adultTotal">₹<?= number_format($pre_adults * $pkg['price_adult']) ?></span>
          </div>
          <?php if($pkg['price_child']): ?>
          <div class="price-row">
            <span>Children (<span id="childCount"><?= $pre_children ?></span> × ₹<?= number_format($pkg['price_child']) ?>)</span>
            <span id="childTotal">₹<?= number_format($pre_children * $pkg['price_child']) ?></span>
          </div>
          <?php endif; ?>
          <div class="price-row total-row">
            <span>Total Amount</span>
            <span id="grandTotal">₹<?= number_format($pre_adults * $pkg['price_adult'] + $pre_children * $pkg['price_child']) ?></span>
          </div>
        </div>

        <div class="booking-note">
          <p>⚠ Payment is collected at the time of booking confirmation. This form submits your booking request.</p>
        </div>

        <button type="submit" class="btn-auth">Submit Booking Request</button>
      </form>
    </div>

    <!-- Package Summary -->
    <div class="pkg-summary-card">
      <img src="assets/images/packages/<?= htmlspecialchars($pkg['image']) ?>" alt="<?= htmlspecialchars($pkg['title']) ?>" onerror="this.src='assets/images/packages/default.jpg'">
      <div class="pkg-summary-body">
        <h3><?= htmlspecialchars($pkg['title']) ?></h3>
        <p class="pkg-dest">📍 <?= htmlspecialchars($pkg['destination']) ?></p>
        <p>⏱ <?= $pkg['duration'] ?> Days</p>
        <?php if($pkg['start_date']): ?>
        <p>🗓 Starts <?= date('d M Y', strtotime($pkg['start_date'])) ?></p>
        <?php endif; ?>
        <div class="pkg-price-sm">
          <span>Adult: ₹<?= number_format($pkg['price_adult']) ?></span>
          <?php if($pkg['price_child']): ?>
          <span>Child: ₹<?= number_format($pkg['price_child']) ?></span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script>
const priceAdult = <?= $pkg['price_adult'] ?>;
const priceChild = <?= $pkg['price_child'] ?? 0 ?>;

function updatePrice() {
    const adults   = parseInt(document.getElementById('adults').value)   || 0;
    const children = parseInt(document.getElementById('children').value) || 0;
    const adultTotal = adults * priceAdult;
    const childTotal = children * priceChild;
    const grand    = adultTotal + childTotal;

    document.getElementById('adultCount').textContent = adults;
    document.getElementById('adultTotal').textContent = '₹' + adultTotal.toLocaleString('en-IN');
    const cc = document.getElementById('childCount');
    const ct = document.getElementById('childTotal');
    if(cc) cc.textContent = children;
    if(ct) ct.textContent = '₹' + childTotal.toLocaleString('en-IN');
    document.getElementById('grandTotal').textContent = '₹' + grand.toLocaleString('en-IN');
}

document.getElementById('adults')?.addEventListener('input', updatePrice);
document.getElementById('children')?.addEventListener('input', updatePrice);
</script>
<script src="assets/js/main.js"></script>
</body>
</html>
