<?php // admin/includes/sidebar.php ?>
<aside class="admin-sidebar" id="adminSidebar">
  <div class="sidebar-brand">
    <a href="../index.php"><span class="brand-icon">✦</span>Travel.com</a>
    <span class="sidebar-tag">Admin Panel</span>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="dashboard.php"  class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='dashboard.php' ?'active':'' ?>">
      <span class="s-icon">📊</span> Dashboard
    </a>

    <div class="nav-section-label">Content</div>
    <a href="packages.php"   class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='packages.php' ?'active':'' ?>">
      <span class="s-icon">🗺</span> Packages
    </a>
    <a href="categories.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='categories.php' ?'active':'' ?>">
      <span class="s-icon">🏷</span> Categories
    </a>

    <div class="nav-section-label">Transactions</div>
    <a href="bookings.php"   class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='bookings.php' ?'active':'' ?>">
      <span class="s-icon">📋</span> Bookings
    </a>
    <a href="enquiries.php"  class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='enquiries.php' ?'active':'' ?>">
      <span class="s-icon">✉</span> Enquiries
    </a>

    <div class="nav-section-label">Users</div>
    <a href="users.php"      class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='users.php' ?'active':'' ?>">
      <span class="s-icon">👥</span> Users
    </a>

    <div class="nav-section-label">Account</div>
    <a href="../index.php"   class="sidebar-link"><span class="s-icon">🌐</span> View Site</a>
    <a href="../logout.php"  class="sidebar-link logout-link"><span class="s-icon">🚪</span> Log Out</a>
  </nav>
</aside>
