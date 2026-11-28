<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../repositories/point-repository.php";

$userId     = isLoggedIn() ? getAuthUser()['id'] : 2;
$summary    = getUserPointSummary($userId);
$badges     = getUserBadges($userId);
$activities = getRecentActivities($userId);

$percent = min(100, round(($summary['food_points'] / max(1, $summary['next_level_points'])) * 100));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Food Points - Tastify</title>
  <link rel="stylesheet" href="../../styles/index.css">
</head>
<body>
  <?php require_once __DIR__ . "/../../components/landing/header.php" ?>

  <main class="container section-block">
    <h1 class="section-heading">Food Points</h1>
    <p class="section-sub">Collect points from every culinary activity and redeem them for prestigious badges and exclusive discounts!</p>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-bottom:36px;">
      <!-- KARTU TOTAL POINTS & LEVEL -->
      <div class="card" style="border:1px solid #93c5fd;">
        <div style="display:flex; gap:20px; align-items:center; margin-bottom:18px;">
          <div style="font-size:56px;">⭐</div>
          <div>
            <h2 style="font-size:32px;"><?= $summary['food_points'] ?> Points</h2>
            <p style="font-weight:700;"><?= htmlspecialchars($summary['level_name']) ?></p>
          </div>
        </div>
        <div style="background:#bfdbfe; height:12px; border-radius:99px; overflow:hidden;">
          <div style="background:var(--navy); width:<?= $percent ?>%; height:100%;"></div>
        </div>
        <p style="text-align:right; font-weight:700; margin-top:6px;"><?= $summary['food_points'] ?>/<?= $summary['next_level_points'] ?></p>
      </div>

      <!-- KARTU RECENT ACTIVITY -->
      <div class="card" style="border:1px solid #93c5fd;">
        <h3 style="margin-bottom:12px;">Recent Activity</h3>
        <?php foreach ($activities as $act): ?>
          <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid var(--line); font-size:14px;">
            <span>🍽️ <?= htmlspecialchars($act['activity_name']) ?></span>
            <strong>+<?= $act['points_earned'] ?></strong>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- BADGES -->
    <h2 class="section-heading" style="margin-bottom:16px;">Badges</h2>
    <div style="display:grid; grid-template-columns:repeat(5, 1fr); gap:16px;">
      <?php foreach ($badges as $b): ?>
        <div class="card text-center" style="border:1px solid #93c5fd;">
          <div style="font-size:40px; margin-bottom:8px;">🏅</div>
          <strong style="font-size:13px;"><?= htmlspecialchars($b['name']) ?></strong>
        </div>
      <?php endforeach; ?>
    </div>
  </main>

  <?php require_once __DIR__ . "/../../components/landing/footer.php" ?>
</body>
</html>