<?php // admin/includes/topbar.php ?>
<header class="admin-topbar">
  <button class="sidebar-toggle" id="sidebarToggle">☰</button>
  <div class="topbar-title"><?= $pageTitle ?? 'Admin Panel' ?></div>
  <div class="topbar-right">
    <span class="topbar-admin">
      <span class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></span>
      <?= htmlspecialchars($_SESSION['user_name']) ?>
    </span>
  </div>
</header>
