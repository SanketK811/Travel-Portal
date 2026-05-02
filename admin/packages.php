<?php
require_once 'includes/auth_guard.php';
$pageTitle = 'Manage Packages';

$msg    = '';
$errors = [];
$action = $_GET['action'] ?? 'list';
$edit_id = (int)($_GET['edit'] ?? 0);

// DELETE
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare("UPDATE packages SET status='inactive' WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: packages.php?msg=deleted'); exit;
}

// RESTORE
if (isset($_GET['restore']) && is_numeric($_GET['restore'])) {
    $pdo->prepare("UPDATE packages SET status='active' WHERE id=?")->execute([(int)$_GET['restore']]);
    header('Location: packages.php?msg=restored'); exit;
}

// SAVE (Add or Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid         = (int)($_POST['pkg_id'] ?? 0);
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $price_adult = (float)($_POST['price_adult'] ?? 0);
    $price_child = (float)($_POST['price_child'] ?? 0);
    $duration    = (int)($_POST['duration'] ?? 1);
    $start_date  = $_POST['start_date'] ?? null;

    if (!$title)       $errors[] = 'Title is required.';
    if (!$destination) $errors[] = 'Destination is required.';
    if ($price_adult <= 0) $errors[] = 'Adult price must be > 0.';
    if ($duration < 1) $errors[] = 'Duration must be at least 1 day.';

    // Handle image upload
    $image = $_POST['existing_image'] ?? 'default.jpg';
    if (!empty($_FILES['image']['name'])) {
        $ext   = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (!in_array($ext, $allowed)) {
            $errors[] = 'Image must be JPG, PNG, or WEBP.';
        } else {
            $newName = 'pkg_' . time() . '.' . $ext;
            $dest    = dirname(__DIR__) . '/assets/images/packages/' . $newName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                $image = $newName;
            } else {
                $errors[] = 'Failed to upload image.';
            }
        }
    }

    if (!$errors) {
        if ($pid) {
            // Update
            $pdo->prepare("UPDATE packages SET title=?,description=?,destination=?,category_id=?,price_adult=?,price_child=?,duration=?,start_date=?,image=? WHERE id=?")
                ->execute([$title,$description,$destination,$category_id,$price_adult,$price_child,$duration,$start_date?:null,$image,$pid]);
        } else {
            // Insert
            $pdo->prepare("INSERT INTO packages (title,description,destination,category_id,price_adult,price_child,duration,start_date,image) VALUES (?,?,?,?,?,?,?,?,?)")
                ->execute([$title,$description,$destination,$category_id,$price_adult,$price_child,$duration,$start_date?:null,$image]);
        }
        header('Location: packages.php?msg=' . ($pid ? 'updated' : 'added')); exit;
    }
}

// Load for edit
$editPkg = null;
if ($edit_id) {
    $editPkg = $pdo->prepare("SELECT * FROM packages WHERE id=?");
    $editPkg->execute([$edit_id]);
    $editPkg = $editPkg->fetch();
    $action = 'form';
}
if ($action === 'add') { $action = 'form'; }

// Fetch all packages
$packages = $pdo->query("
    SELECT p.*, c.name AS category_name
    FROM packages p LEFT JOIN categories c ON p.category_id=c.id
    ORDER BY p.created_at ASC
")->fetchAll();

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Packages – Admin</title>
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
    <div class="alert alert-success">Package <?= htmlspecialchars($_GET['msg']) ?> successfully.</div>
    <?php endif; ?>

    <?php if($action === 'form'): ?>
    <!-- ADD / EDIT FORM -->
    <div class="admin-card" style="max-width:860px">
      <div class="card-header">
        <h3><?= $editPkg ? 'Edit Package' : 'Add New Package' ?></h3>
        <a href="packages.php" class="btn-sm">← Back to List</a>
      </div>

      <?php if($errors): ?>
      <div class="alert alert-error"><?php foreach($errors as $e): ?><p>⚠ <?= htmlspecialchars($e) ?></p><?php endforeach; ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="auth-form">
        <input type="hidden" name="pkg_id" value="<?= $editPkg['id'] ?? 0 ?>">
        <input type="hidden" name="existing_image" value="<?= htmlspecialchars($editPkg['image'] ?? 'default.jpg') ?>">

        <div class="form-row">
          <div class="form-group" style="flex:2">
            <label>Package Title *</label>
            <input type="text" name="title" value="<?= htmlspecialchars($editPkg['title'] ?? $_POST['title'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>Category</label>
            <select name="category_id">
              <option value="">-- Select --</option>
              <?php foreach($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= ($editPkg['category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea name="description" rows="4"><?= htmlspecialchars($editPkg['description'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Destination *</label>
            <input type="text" name="destination" value="<?= htmlspecialchars($editPkg['destination'] ?? '') ?>" placeholder="City, State" required>
          </div>
          <div class="form-group">
            <label>Duration (days) *</label>
            <input type="number" name="duration" value="<?= $editPkg['duration'] ?? 1 ?>" min="1" required>
          </div>
          <div class="form-group">
            <label>Start Date</label>
            <input type="date" name="start_date" value="<?= $editPkg['start_date'] ?? '' ?>">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Adult Price (₹) *</label>
            <input type="number" name="price_adult" value="<?= $editPkg['price_adult'] ?? '' ?>" min="0" step="0.01" required>
          </div>
          <div class="form-group">
            <label>Child Price (₹)</label>
            <input type="number" name="price_child" value="<?= $editPkg['price_child'] ?? 0 ?>" min="0" step="0.01">
          </div>
        </div>

        <div class="form-group">
          <label>Package Image</label>
          <?php if(!empty($editPkg['image']) && $editPkg['image'] !== 'default.jpg'): ?>
          <p style="margin-bottom:.5rem;font-size:.85rem;color:#666">Current: <?= htmlspecialchars($editPkg['image']) ?></p>
          <?php endif; ?>
          <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
          <p class="field-hint">JPG/PNG/WEBP. Leave blank to keep existing image.</p>
        </div>

        <button type="submit" class="btn-auth"><?= $editPkg ? 'Update Package' : 'Add Package' ?></button>
      </form>
    </div>

    <?php else: ?>
    <!-- PACKAGE LIST -->
    <div class="card-header" style="margin-bottom:1rem">
      <span></span>
      <a href="packages.php?action=add" class="btn-auth" style="padding:.6rem 1.4rem">+ Add New Package</a>
    </div>

    <div class="admin-card">
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr><th>#</th><th>Image</th><th>Title</th><th>Destination</th><th>Category</th><th>Price</th><th>Days</th><th>Status</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php foreach($packages as $p): ?>
            <tr class="<?= $p['status']==='inactive' ? 'row-inactive' : '' ?>">
              <td><?= $p['id'] ?></td>
              <td><img src="../assets/images/packages/<?= htmlspecialchars($p['image']) ?>" style="width:60px;height:44px;object-fit:cover;border-radius:6px" onerror="this.src='../assets/images/packages/default.jpg'"></td>
              <td><strong><?= htmlspecialchars($p['title']) ?></strong></td>
              <td><?= htmlspecialchars($p['destination']) ?></td>
              <td><?= htmlspecialchars($p['category_name'] ?? '–') ?></td>
              <td>₹<?= number_format($p['price_adult']) ?></td>
              <td><?= $p['duration'] ?></td>
              <td><span class="badge badge-<?= $p['status'] === 'active' ? 'confirmed' : 'cancelled' ?>"><?= ucfirst($p['status']) ?></span></td>
              <td class="action-btns">
                <a href="packages.php?edit=<?= $p['id'] ?>" class="btn-sm">Edit</a>
                <?php if($p['status']==='active'): ?>
                <a href="packages.php?delete=<?= $p['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Deactivate this package?')">Deactivate</a>
                <?php else: ?>
                <a href="packages.php?restore=<?= $p['id'] ?>" class="btn-sm btn-success">Restore</a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
