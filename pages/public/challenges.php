<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../repositories/challenge-repository.php";
require_once __DIR__ . "/../../repositories/menu-repository.php";

$userId = isLoggedIn() ? getAuthUser()['id'] : 2;
$tabStatus = ($_GET['status'] ?? 'active') === 'completed' ? 'completed' : 'active';

$challenges = getChallengesWithProgress($userId, $tabStatus);
$featured   = $challenges[0] ?? null;
$others     = array_slice($challenges, 1);

$spinMenu = getRandomMenu();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Food Challenge - Tastify</title>
  <link rel="stylesheet" href="../../styles/index.css">
</head>
<body>
  <?php require_once __DIR__ . "/../../components/landing/header.php" ?>

  <main class="container section-block">
    <h1 class="section-heading">Food Challenge</h1>
    <p class="section-sub">Complete the Following Challenges to Earn Points and Exclusive Discounts!</p>

    <div class="category-pills" style="margin-bottom:20px;">
      <a href="challenges.php?status=active" class="pill-btn <?= $tabStatus === 'active' ? 'active' : '' ?>">Active Challenges</a>
      <a href="challenges.php?status=completed" class="pill-btn <?= $tabStatus === 'completed' ? 'active' : '' ?>">Completed</a>
    </div>

    <?php if ($featured): ?>
      <div class="card" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px; border:1px solid #93c5fd;">
        <div style="display:flex; gap:20px; align-items:center;">
          <div style="font-size:52px;">🏅</div>
          <div>
            <h2><?= htmlspecialchars($featured['title']) ?></h2>
            <p><?= htmlspecialchars($featured['description']) ?></p>
            <p style="margin:8px 0;">Progress: <strong><?= $featured['current_progress'] ?>/<?= $featured['target_count'] ?></strong></p>
            <p style="color:var(--navy); font-weight:700;">⭐ + <?= $featured['reward_points'] ?> Food Points</p>
          </div>
        </div>
        <form method="POST" action="../../actions/challenges/progress.php">
          <input type="hidden" name="challenge_id" value="<?= $featured['id'] ?>">
          <button type="submit" class="pill-btn">View / Check-in Challenge (+1)</button>
        </form>
      </div>
    <?php endif; ?>

    <h3 class="sub-heading">Other Challenges</h3>
    <div class="grid-3" style="margin-bottom:44px;">
      <?php foreach ($others as $c): ?>
        <div class="card" style="display:flex; justify-content:space-between; align-items:center;">
          <div>
            <h4><?= htmlspecialchars($c['title']) ?></h4>
            <p class="section-sub" style="margin:4px 0;"><?= htmlspecialchars($c['description']) ?></p>
            <small>Progress: <?= $c['current_progress'] ?>/<?= $c['target_count'] ?> (+<?= $c['reward_points'] ?> pts)</small>
          </div>
          <form method="POST" action="../../actions/challenges/progress.php">
            <input type="hidden" name="challenge_id" value="<?= $c['id'] ?>">
            <button type="submit" class="btn btn-outline btn-sm">+1</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- WHAT SHOULD I EAT TODAY? (SPIN WHEEL) -->
    <div style="display:grid; grid-template-columns:1.2fr 1fr; gap:32px; align-items:center;">
      <div class="text-center">
        <h2 class="section-heading">What should I eat today?</h2>
        <p class="section-sub">Spin the wheel and let FOODSPOT choose for you!</p>
        <div style="width:280px; height:280px; border-radius:50%; margin:0 auto; border:10px solid var(--navy); background:conic-gradient(#bfdbfe 0 60deg, #1d5ba8 60deg 120deg, #bfdbfe 120deg 180deg, #1d5ba8 180deg 240deg, #bfdbfe 240deg 300deg, #1d5ba8 300deg 360deg); display:flex; align-items:center; justify-content:center;">
          <div style="width:76px; height:76px; border-radius:50%; background:var(--navy); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:bold;">SPIN</div>
        </div>
      </div>

      <?php if ($spinMenu): ?>
        <div class="card text-center" style="border:1px solid #93c5fd;">
          <h2 style="margin-bottom:14px;">Your Food Today!</h2>
          <img src="<?= htmlspecialchars($spinMenu['image_url']) ?>" alt="<?= htmlspecialchars($spinMenu['name']) ?>" style="width:180px; height:140px; object-fit:cover; border-radius:12px; margin-bottom:12px;">
          <h3><?= htmlspecialchars($spinMenu['name']) ?></h3>
          <p class="section-sub"><?= htmlspecialchars($spinMenu['description'] ?? 'Delicious, nutritionally balanced food.') ?></p>
          <p style="font-weight:700; margin-bottom:16px;">Rp<?= number_format($spinMenu['price'], 0, ',', '.') ?></p>
          <div style="display:flex; flex-direction:column; gap:10px;">
            <a href="menu-detail.php?restaurant_id=<?= $spinMenu['restaurant_id'] ?>" class="pill-btn">View Restaurant</a>
            <a href="challenges.php?spin=1" class="pill-btn">Spin Again</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <?php require_once __DIR__ . "/../../components/landing/footer.php" ?>
</body>
</html>