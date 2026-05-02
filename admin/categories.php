<?php
require_once 'includes/auth_guard.php';
$pageTitle = 'Manage Categories';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid  = (int)($_POST['cat_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $icon = trim($_POST['icon'] ?? '🏔');

    if (!$name) $errors[] = 'Category name is required.';

    if (!$errors) {
        if ($cid) {
            $pdo->prepare("UPDATE categories SET name=?,icon=? WHERE id=?")->execute([$name,$icon,$cid]);
        } else {
            // Check unique
            $exists = $pdo->prepare("SELECT id FROM categories WHERE name=?");
            $exists->execute([$name]);
            if ($exists->fetch()) {
                $errors[] = 'A category with this name already exists.';
            } else {
                $pdo->prepare("INSERT INTO categories (name,icon) VALUES (?,?)")->execute([$name,$icon]);
            }
        }
        if (!$errors) { header('Location: categories.php?msg=saved'); exit; }
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    // Only delete if no packages linked
    $linked = $pdo->prepare("SELECT COUNT(*) FROM packages WHERE category_id=?");
    $linked->execute([(int)$_GET['delete']]);
    if ($linked->fetchColumn() > 0) {
        $deleteError = 'Cannot delete: packages are linked to this category.';
    } else {
        $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([(int)$_GET['delete']]);
        header('Location: categories.php?msg=deleted'); exit;
    }
}

$editCat = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editCat = $pdo->prepare("SELECT * FROM categories WHERE id=?");
    $editCat->execute([(int)$_GET['edit']]);
    $editCat = $editCat->fetch();
}

$categories = $pdo->query("
    SELECT c.*, COUNT(p.id) AS pkg_count
    FROM categories c
    LEFT JOIN packages p ON p.category_id = c.id AND p.status='active'
    GROUP BY c.id ORDER BY c.id ASC
")->fetchAll();

$icons = ['⛰','🏖','🧗','🏛','🦁','🙏','🏜','🌊','🌋','🏕','🚢','🌍','🏙'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Categories – Admin</title>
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
    <div class="alert alert-success">Category <?= htmlspecialchars($_GET['msg']) ?> successfully.</div>
    <?php endif; ?>
    <?php if(isset($deleteError)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($deleteError) ?></div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 1.5fr;gap:2rem;align-items:start">

      <!-- Form -->
      <div class="admin-card">
        <div class="card-header">
          <h3><?= $editCat ? 'Edit Category' : 'Add Category' ?></h3>
          <?php if($editCat): ?><a href="categories.php" class="btn-sm">+ New</a><?php endif; ?>
        </div>
        <?php if($errors): ?>
        <div class="alert alert-error"><?php foreach($errors as $e): ?><p>⚠ <?= htmlspecialchars($e) ?></p><?php endforeach; ?></div>
        <?php endif; ?>
        <form method="POST" class="auth-form">
          <input type="hidden" name="cat_id" value="<?= $editCat['id'] ?? 0 ?>">
          <div class="form-group">
            <label>Category Name *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($editCat['name'] ?? '') ?>" placeholder="e.g. Hill Station" required>
          </div>
          <div class="form-group">
            <label>Icon (emoji)</label>
            <div class="icon-picker">
              <?php foreach($icons as $ic): ?>
              <button type="button" class="icon-btn" onclick="document.getElementById('iconInput').value='<?= $ic ?>';this.closest('.icon-picker').querySelectorAll('.icon-btn').forEach(b=>b.classList.remove('selected'));this.classList.add('selected')"><?= $ic ?></button>
              <?php endforeach; ?>
            </div>
            <input type="text" name="icon" id="iconInput" value="<?= htmlspecialchars($editCat['icon'] ?? '🏔') ?>" placeholder="Paste emoji" style="margin-top:.5rem;max-width:120px">
          </div>
          <button type="submit" class="btn-auth"><?= $editCat ? 'Update' : 'Add Category' ?></button>
        </form>
      </div>

      <!-- List -->
      <div class="admin-card">
        <div class="card-header"><h3>All Categories</h3></div>
        <div class="table-wrap">
          <table class="admin-table">
            <thead><tr><th>#</th><th>Icon</th><th>Name</th><th>Packages</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach($categories as $cat): ?>
              <tr>
                <td><?= $cat['id'] ?></td>
                <td style="font-size:1.5rem"><?= $cat['icon'] ?></td>
                <td><strong><?= htmlspecialchars($cat['name']) ?></strong></td>
                <td><?= $cat['pkg_count'] ?></td>
                <td class="action-btns">
                  <a href="categories.php?edit=<?= $cat['id'] ?>" class="btn-sm">Edit</a>
                  <a href="categories.php?delete=<?= $cat['id'] ?>" class="btn-sm btn-danger"
                     onclick="return confirm('Delete this category?')">Delete</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
