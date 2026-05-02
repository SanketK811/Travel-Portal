<?php
session_start();
require_once 'config/db.php';

// Fetch featured packages
$featured = $pdo->query("SELECT * FROM packages WHERE status='active' ORDER BY created_at DESC LIMIT 6")->fetchAll();

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Travel.com – Discover Your Next Adventure</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg">
    <div class="hero-overlay"></div>
    <img src="assets/images/hero-bg.jpg" alt="Hero" class="hero-img">
  </div>
  <div class="hero-content">
    <p class="hero-tag">✦ Curated Journeys</p>
    <h1 class="hero-title">Where Do You<br><em>Want to Go?</em></h1>
    <p class="hero-sub">Handpicked travel packages across India's most breathtaking destinations</p>

    <!-- Search Bar -->
    <form class="search-bar" action="packages.php" method="GET">
      <div class="search-group">
        <label>Destination</label>
        <input type="text" name="destination" placeholder="City, region, or landmark…">
      </div>
      <div class="search-divider"></div>
      <div class="search-group">
        <label>Category</label>
        <select name="category">
          <option value="">All types</option>
          <?php foreach($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="search-divider"></div>
      <div class="search-group">
        <label>Max Budget (₹)</label>
        <input type="number" name="max_price" placeholder="e.g. 15000">
      </div>
      <button type="submit" class="btn-search">Search</button>
    </form>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section categories-section">
  <div class="container">
    <div class="section-header">
      <p class="section-tag">Browse by Type</p>
      <h2 class="section-title">Travel Your Way</h2>
    </div>
    <div class="categories-grid">
      <?php foreach($categories as $cat): ?>
      <a href="packages.php?category=<?= $cat['id'] ?>" class="category-card" style="background-image:url('assets/images/cat_<?= strtolower($cat['name']) ?>.jpg')">
        <div class="cat-overlay"></div>
        <span class="cat-icon"><?= htmlspecialchars($cat['icon'] ?? '🏔') ?></span>
        <span class="cat-name"><?= htmlspecialchars($cat['name']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FEATURED PACKAGES -->
<section class="section packages-section">
  <div class="container">
    <div class="section-header">
      <p class="section-tag">Handpicked for You</p>
      <h2 class="section-title">Featured Packages</h2>
      <a href="packages.php" class="view-all">View All →</a>
    </div>
    <div class="packages-grid">
      <?php foreach($featured as $pkg): ?>
      <div class="pkg-card">
        <div class="pkg-img-wrap">
          <img src="assets/images/packages/<?= htmlspecialchars($pkg['image']) ?>" alt="<?= htmlspecialchars($pkg['title']) ?>">
          <span class="pkg-badge"><?= htmlspecialchars($pkg['category_name'] ?? 'Tour') ?></span>
          <span class="pkg-duration"><?= $pkg['duration'] ?> Days</span>
        </div>
        <div class="pkg-body">
          <p class="pkg-dest">📍 <?= htmlspecialchars($pkg['destination']) ?></p>
          <h3 class="pkg-title"><?= htmlspecialchars($pkg['title']) ?></h3>
          <p class="pkg-desc"><?= htmlspecialchars(substr($pkg['description'], 0, 90)) ?>…</p>
          <div class="pkg-footer">
            <div class="pkg-price">
              <span class="price-from">from</span>
              <span class="price-amt">₹<?= number_format($pkg['price_adult']) ?></span>
              <span class="price-per">/ adult</span>
            </div>
            <a href="package_details.php?id=<?= $pkg['id'] ?>" class="btn-pkg">Explore</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="section why-section">
  <div class="container why-container">
    <div class="why-text">
      <p class="section-tag">Why Travel.com?</p>
      <h2 class="section-title">Travel With Confidence</h2>
      <p class="why-body">We take care of everything — from handpicking the finest stays to crafting seamless itineraries, so you can focus on making memories.</p>
      <div class="why-points">
        <div class="why-point"><span class="why-icon">✦</span><div><strong>Curated Packages</strong><p>Every tour carefully vetted by our travel experts.</p></div></div>
        <div class="why-point"><span class="why-icon">✦</span><div><strong>Best Price Promise</strong><p>Transparent pricing, no hidden charges ever.</p></div></div>
        <div class="why-point"><span class="why-icon">✦</span><div><strong>24/7 Support</strong><p>Our team is always a call or message away.</p></div></div>
      </div>
    </div>
    <div class="why-image">
      <img src="https://img.freepik.com/free-vector/vacation-holidays-background-with-realistic-globe-suitcase-photo-camera_1284-10476.jpg" alt="Travel Experience">
      <div class="why-badge"><span class="badge-num">4.9★</span><span class="badge-label">Avg. Rating</span></div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section testimonials-section">
  <div class="container">
    
  
  </div>
</section>

<!-- CTA BANNER -->
<section class="cta-section">
  <div class="cta-overlay"></div>
  <div class="cta-content">
    <h2>Ready for Your Next Adventure?</h2>
    <p>Sign up today and get exclusive early-bird offers on upcoming packages.</p>
    <a href="register.php" class="btn-cta">Start Planning</a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
