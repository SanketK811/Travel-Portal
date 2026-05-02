<?php
require_once 'includes/auth_guard.php';
$pageTitle = 'Manage Users';

// Toggle block
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $uid = (int)$_GET['toggle'];
    if ($uid !== $_SESSION['user_id']) { // can't block yourself
        $cur = $pdo->prepare("SELECT is_blocked FROM users WHERE id=?");
        $cur->execute([$uid]);
        $cur = $cur->fetchColumn();
        $pdo->prepare("UPDATE users SET is_blocked=? WHERE id=?")->execute([!$cur, $uid]);
    }
    header('Location: users.php?msg=updated'); exit;
}

// Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    if ($uid !== $_SESSION['user_id']) {
        $pdo->prepare("DELETE FROM users WHERE id=? AND role='user'")->execute([$uid]);
    }
    header('Location: users.php?msg=deleted'); exit;
}

$search = trim($_GET['q'] ?? '');
$where  = ["role='user'"];
$params = [];
if ($search) {
    $where[]  = "(name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params   = ["%$search%", "%$search%", "%$search%"];
}
$whereSQL = implode(' AND ', $where);

$users = $pdo->prepare("
    SELECT u.*, (SELECT COUNT(*) FROM bookings b WHERE b.user_id=u.id) AS booking_count
    FROM users u
    WHERE $whereSQL
    ORDER BY u.created_at DESC
");
$users->execute($params);
$users = $users->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users – Admin</title>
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
    <div class="alert alert-success">Action completed successfully.</div>
    <?php endif; ?>

    <form method="GET" class="admin-search-form">
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name, email, phone…">
      <button type="submit" class="btn-sm">Search</button>
      <?php if($search): ?><a href="users.php" class="btn-sm">Clear</a><?php endif; ?>
    </form>

    <div class="admin-card">
      <div class="card-header">
        <h3>All Users <span style="color:#888;font-size:.9rem">(<?= count($users) ?>)</span></h3>
      </div>
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Joined</th><th>Status</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php if(empty($users)): ?>
            <tr><td colspan="8" style="text-align:center;padding:3rem;color:#888">No users found.</td></tr>
            <?php endif; ?>
            <?php foreach($users as $u): ?>
            <tr class="<?= $u['is_blocked'] ? 'row-inactive' : '' ?>">
              <td><?= $u['id'] ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:.6rem">
                  <span class="user-avatar" style="width:32px;height:32px;font-size:.8rem"><?= strtoupper(substr($u['name'],0,1)) ?></span>
                  <?= htmlspecialchars($u['name']) ?>
                </div>
              </td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= htmlspecialchars($u['phone'] ?? '–') ?></td>
              <td><a href="bookings.php?q=<?= urlencode($u['email']) ?>"><?= $u['booking_count'] ?> booking<?= $u['booking_count']!=1?'s':'' ?></a></td>
              <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
              <td>
                <?php if($u['is_blocked']): ?>
                <span class="badge badge-cancelled">Blocked</span>
                <?php else: ?>
                <span class="badge badge-confirmed">Active</span>
                <?php endif; ?>
              </td>
              <td class="action-btns">
                <a href="users.php?toggle=<?= $u['id'] ?>" class="btn-sm <?= $u['is_blocked']?'btn-success':'btn-warning' ?>"
                   onclick="return confirm('<?= $u['is_blocked']?'Unblock':'Block' ?> this user?')">
                  <?= $u['is_blocked'] ? 'Unblock' : 'Block' ?>
                </a>
                <a href="users.php?delete=<?= $u['id'] ?>" class="btn-sm btn-danger"
                   onclick="return confirm('Permanently delete this user and all their data?')">Delete</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
