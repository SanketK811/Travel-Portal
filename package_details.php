<?php
session_start();
require_once 'config/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: packages.php'); exit; }

$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM packages p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ? AND p.status='active'");
$stmt->execute([$id]);
$pkg = $stmt->fetch();
if (!$pkg) { header('Location: packages.php'); exit; }

// Related packages
$rel = $pdo->prepare("SELECT * FROM packages WHERE category_id = ? AND id != ? AND status='active' LIMIT 3");
$rel->execute([$pkg['category_id'], $id]);
$related = $rel->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pkg['title']) ?> – Travel.com</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<!-- Package Hero -->
<div class="detail-hero" style="background-image:url('assets/images/packages/<?= htmlspecialchars($pkg['image']) ?>')">
  <div class="detail-hero-overlay"></div>
  <div class="detail-hero-content container">
    <span class="pkg-badge-lg"><?= htmlspecialchars($pkg['category_name'] ?? 'Tour') ?></span>
    <h1><?= htmlspecialchars($pkg['title']) ?></h1>
    <div class="detail-meta">
      <span>📍 <?= htmlspecialchars($pkg['destination']) ?></span>
      <span>⏱ <?= $pkg['duration'] ?> Days</span>
      <?php if($pkg['start_date']): ?>
      <span>🗓 From <?= date('d M Y', strtotime($pkg['start_date'])) ?></span>
      <?php endif; ?>
    </div>
  </div>
</div>

<section class="section">
  <div class="container detail-layout">

    <!-- Main Content -->
    <main class="detail-main">
      <div class="detail-card">
        <h2>About This Tour</h2>
        <p class="detail-desc"><?= nl2br(htmlspecialchars($pkg['description'])) ?></p>
      </div>

      <div class="detail-card">
        <h2>Package Highlights</h2>
        <ul class="highlights-list">
          <li>✦ <?= $pkg['duration'] ?>-day fully guided tour</li>
          <li>✦ Destination: <?= htmlspecialchars($pkg['destination']) ?></li>
          <li>✦ Professional tour manager throughout</li>
          <li>✦ Comfortable hotel accommodations</li>
          <li>✦ All sightseeing as per itinerary</li>
          <li>✦ Meals included (breakfast + dinner)</li>
        </ul>
      </div>

      <!-- Image Gallery -->
      <div class="detail-card">
        <h2>Gallery</h2>
        <div class="img-gallery">
          <img src="assets/images/packages/<?= htmlspecialchars($pkg['image']) ?>" alt="Main" onerror="this.src='assets/images/packages/default.jpg'">
          <img src="assets/images/packages/gallery1.jpg" alt="" onerror="this.src='assets/images/packages/default.jpg'">
          <img src="assets/images/packages/gallery2.jpg" alt="" onerror="this.src='assets/images/packages/default.jpg'">
        </div>
      </div>
    </main>

    <!-- Booking Sidebar -->
    <aside class="booking-sidebar">
      <div class="booking-card">
        <div class="price-display">
          <span class="price-from">Starting from</span>
          <span class="price-big">₹<?= number_format($pkg['price_adult']) ?></span>
          <span class="price-per">per adult</span>
          <?php if($pkg['price_child']): ?>
          <span class="price-child">₹<?= number_format($pkg['price_child']) ?> / child</span>
          <?php endif; ?>
        </div>

        <?php if(isset($_SESSION['user_id'])): ?>
        <!-- Quick Booking Form -->
        <form action="booking_form.php" method="GET" class="quick-book-form">
          <input type="hidden" name="id" value="<?= $pkg['id'] ?>">
          <div class="form-group">
            <label>Travel Date</label>
            <input type="date" name="date" min="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="form-row-sm">
            <div class="form-group">
              <label>Adults</label>
              <input type="number" name="adults" value="1" min="1" max="20">
            </div>
            <div class="form-group">
              <label>Children</label>
              <input type="number" name="children" value="0" min="0" max="20">
            </div>
          </div>
          <button type="submit" class="btn-book-now">Book Now</button>
        </form>
        <?php else: ?>
        <a href="login.php?redirect=package_details.php?id=<?= $pkg['id'] ?>" class="btn-book-now">Login to Book</a>
        <?php endif; ?>

        <div class="booking-notes">
          <p>✓ Instant booking confirmation</p>
          <p>✓ Free cancellation up to 72 hours</p>
          <p>✓ Secure payment</p>
        </div>
      </div>

      <div class="contact-card">
        <h4>Need Help?</h4>
        <p>Our travel experts are here to assist you.</p>
        <a href="contact.php" class="btn-enquiry">Send Enquiry</a>
        <p class="phone-cta">📞 +91 98765 43210</p>
      </div>
    </aside>
  </div>
</section>

<!-- Related Packages -->
<?php if($related): ?>
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">You May Also Like</h2>
    </div>
    <div class="packages-grid">
      <?php foreach($related as $r): ?>
      <div class="pkg-card">
        <div class="pkg-img-wrap">
          <img src="assets/images/packages/<?= htmlspecialchars($r['image']) ?>" alt="<?= htmlspecialchars($r['title']) ?>" onerror="this.src='assets/images/packages/default.jpg'">
          <span class="pkg-duration"><?= $r['duration'] ?> Days</span>
        </div>
        <div class="pkg-body">
          <p class="pkg-dest">📍 <?= htmlspecialchars($r['destination']) ?></p>
          <h3 class="pkg-title"><?= htmlspecialchars($r['title']) ?></h3>
          <div class="pkg-footer">
            <div class="pkg-price">
              <span class="price-from">from</span>
              <span class="price-amt">₹<?= number_format($r['price_adult']) ?></span>
            </div>
            <a href="package_details.php?id=<?= $r['id'] ?>" class="btn-pkg">Explore</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
