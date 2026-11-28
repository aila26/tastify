<?php
require_once __DIR__ . "/../../middleware/auth.php";
$user = getAuthUser();
?>
<header class="topbar">
  <div>
    <h1><?= $pageTitle ?></h1>
    <p><?= $pageSubtitle ?></p>
  </div>

  <div class="topbar-user">
    <span>⭐ <?= $user['food_points'] ?? 0 ?> pts</span> |
    <strong><?= htmlspecialchars($user['name'] ?? 'Tamu') ?></strong>
    <span class="badge"><?= htmlspecialchars($user['role'] ?? '-') ?></span>
  </div>
</header>