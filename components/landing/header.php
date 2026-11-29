<?php
require_once __DIR__ . "/../../middleware/auth.php";
$authUser = getAuthUser();
?>
<header class="tastify-navbar">
  <a href="/index.php" class="tastify-logo">
    <span class="logo-circle">TASTIFY</span>
  </a>

  <nav class="tastify-nav-links">
    <a href="/index.php" class="<?= ($currentUri === '/' || strpos($currentUri, 'index.php') !== false) ? 'active' : '' ?>">HOME</a>
    <a href="/pages/public/restaurants.php" class="<?= strpos($currentUri, 'restaurants.php') !== false ? 'active' : '' ?>">RESTAURANT</a>
    <a href="/pages/public/menu-detail.php" class="<?= strpos($currentUri, 'menu-detail.php') !== false ? 'active' : '' ?>">MENU</a>
    <a href="/pages/public/challenges.php" class="<?= strpos($currentUri, 'challenges.php') !== false ? 'active' : '' ?>">CHALLENGES</a>
    <a href="/pages/public/food-points.php" class="<?= strpos($currentUri, 'food-points.php') !== false ? 'active' : '' ?>">FOOD POINTS</a>
  </nav>

  <div class="tastify-nav-icons">
    <a href="/index.php#search-bar" title="Cari Makanan" class="icon-btn">🔍</a>
    <?php if ($authUser): ?>
      <a href="/pages/menus/index.php" class="btn btn-primary btn-sm">Dashboard (<?= htmlspecialchars($authUser['name']) ?>)</a>
    <?php else: ?>
      <a href="/pages/auth/login.php" title="Masuk / Daftar" class="icon-btn">👤</a>
    <?php endif; ?>
  </div>
</header>
