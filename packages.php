<?php
session_start();
require_once 'config/db.php';

// Filter inputs
$destination = trim($_GET['destination'] ?? '');
$category_id = (int)($_GET['category'] ?? 0);
$max_price   = (float)($_GET['max_price'] ?? 0);
$sort        = $_GET['sort'] ?? 'newest';

// Build query
$where  = ["p.status = 'active'"];
$params = [];

if ($destination) {
    $where[]  = "(p.destination LIKE ? OR p.title LIKE ?)";
    $params[] = "%$destination%";
    $params[] = "%$destination%";
}
if ($category_id) {
    $where[]  = "p.category_id = ?";
    $params[] = $category_id;
}
if ($max_price > 0) {
    $where[]  = "p.price_adult <= ?";
    $params[] = $max_price;
}

$order = match($sort) {
    'price_asc'  => 'p.price_adult ASC',
    'price_desc' => 'p.price_adult DESC',
    'duration'   => 'p.duration ASC',
    default      => 'p.created_at DESC',
};

$whereSQL = implode(' AND ', $where);
$sql = "SELECT p.*, c.name AS category_name
        FROM packages p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE $whereSQL
        ORDER BY $order";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$packages = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Packages –  Travel.com</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="page-banner">
  <div class="page-banner-overlay"></div>
  <div class="page-banner-content">
    <p class="section-tag">Our Collection</p>
    <h1>All Travel Packages</h1>
    <p>Discover <?= count($packages) ?> handpicked tours and adventures</p>
  </div>
</div>

<section class="section">
  <div class="container packages-layout">

    <!-- Sidebar Filters -->
    <aside class="filter-sidebar">
      <h3 class="filter-title">Filter & Sort</h3>
      <form method="GET" class="filter-form">
        <div class="filter-group">
          <label>Destination</label>
          <input type="text" name="destination" value="<?= htmlspecialchars($destination) ?>" placeholder="Search destination…">
        </div>
        <div class="filter-group">
          <label>Category</label>
          <select name="category">
            <option value="">All Categories</option>
            <?php foreach($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['icon'] . ' ' . $cat['name']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="filter-group">
          <label>Max Price (₹)</label>
          <input type="number" name="max_price" value="<?= $max_price ?: '' ?>" placeholder="e.g. 20000" min="0" step="500">
        </div>
        <div class="filter-group">
          <label>Sort By</label>
          <select name="sort">
            <option value="newest"     <?= $sort=='newest'     ? 'selected':'' ?>>Newest First</option>
            <option value="price_asc"  <?= $sort=='price_asc'  ? 'selected':'' ?>>Price: Low → High</option>
            <option value="price_desc" <?= $sort=='price_desc' ? 'selected':'' ?>>Price: High → Low</option>
            <option value="duration"   <?= $sort=='duration'   ? 'selected':'' ?>>Duration</option>
          </select>
        </div>
        <button type="submit" class="btn-filter">Apply Filters</button>
        <a href="packages.php" class="btn-clear">Clear All</a>
      </form>

      <!-- Category Quick Links -->
      <div class="quick-cats">
        <h4>Quick Categories</h4>
        <?php foreach($categories as $cat): ?>
        <a href="packages.php?category=<?= $cat['id'] ?>" class="quick-cat <?= $category_id == $cat['id'] ? 'active' : '' ?>">
          <?= htmlspecialchars($cat['icon'] . ' ' . $cat['name']) ?>
        </a>
        <?php endforeach; ?>
      </div>
    </aside>

    <!-- Packages Grid -->
    <main class="packages-main">
      <?php if($destination || $category_id || $max_price): ?>
      <div class="results-info">
        <p>Showing <strong><?= count($packages) ?></strong> result<?= count($packages) != 1 ? 's' : '' ?>
        <?= $destination ? " for \"$destination\"" : '' ?></p>
      </div>
      <?php endif; ?>

      <?php if(empty($packages)): ?>
      <div class="empty-state">
        <span class="empty-icon">🗺</span>
        <h3>No packages found</h3>
        <p>Try adjusting your filters or <a href="packages.php">view all packages</a>.</p>
      </div>
      <?php else: ?>
      <div class="packages-grid">
        <?php foreach($packages as $pkg): ?>
        <div class="pkg-card">
          <div class="pkg-img-wrap">
            <img src="assets/images/packages/<?= htmlspecialchars($pkg['image']) ?>"
                 alt="<?= htmlspecialchars($pkg['title']) ?>"
                 onerror="this.src='assets/images/packages/default.jpg'">
            <span class="pkg-badge"><?= htmlspecialchars($pkg['category_name'] ?? 'Tour') ?></span>
            <span class="pkg-duration"><?= $pkg['duration'] ?> Days</span>
          </div>
          <div class="pkg-body">
            <p class="pkg-dest">📍 <?= htmlspecialchars($pkg['destination']) ?></p>
            <h3 class="pkg-title"><?= htmlspecialchars($pkg['title']) ?></h3>
            <p class="pkg-desc"><?= htmlspecialchars(substr($pkg['description'], 0, 90)) ?>…</p>
            <?php if($pkg['start_date']): ?>
            <p class="pkg-date">🗓 From <?= date('d M Y', strtotime($pkg['start_date'])) ?></p>
            <?php endif; ?>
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
      <?php endif; ?>
    </main>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
