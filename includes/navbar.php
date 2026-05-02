<?php // includes/navbar.php ?>
<nav class="navbar" id="navbar">
  <div class="nav-container">
    <a href="index.php" class="nav-brand">
      <span class="brand-icon">✦</span>Travel.com
    </a>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="packages.php">Packages</a></li>
      <li><a href="contact.php">Contact</a></li>
      <?php if(isset($_SESSION['user_id'])): ?>
      <li class="nav-dropdown">
        <a href="#" class="nav-user">
          <span class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></span>
          <?= htmlspecialchars($_SESSION['user_name']) ?> ▾
        </a>
        <ul class="dropdown-menu">
          <li><a href="profile.php">My Profile</a></li>
          <li><a href="my_bookings.php">My Bookings</a></li>
          <?php if($_SESSION['user_role'] === 'admin'): ?>
          <li class="dropdown-divider"></li>
          <li><a href="admin/dashboard.php">Admin Panel</a></li>
          <?php endif; ?>
          <li class="dropdown-divider"></li>
          <li><a href="logout.php" class="logout-link">Log Out</a></li>
        </ul>
      </li>
      <?php else: ?>
      <li><a href="login.php" class="btn-nav-login">Log In</a></li>
      <li><a href="register.php" class="btn-nav-reg">Register</a></li>
      <?php endif; ?>
    </ul>
    <button class="hamburger" id="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
