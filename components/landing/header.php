<?php
require_once __DIR__ . "/../../middleware/auth.php";
$authUser = getAuthUser();
?>
<header class="tastify-navbar">
  <a href="/index.php" class="tastify-logo">
    <span class="logo-circle">TASTIFY</span>
  </a>

  <nav class="tastify-nav-links">
    <a href="/index.php" class="active">HOME</a>
    <a href="/index.php#restaurants">RESTAURANT</a>
    <a href="/index.php#trending">MENU</a>
    <a href="/index.php#features">CHALLENGES</a>
    <a href="/pages/menus/index.php">FOOD POINTS</a>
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