<?php
require_once __DIR__ . "/../../middleware/auth.php";
require_once __DIR__ . "/../../config/database.php";

$restoId = intval($_GET['restaurant_id'] ?? 2); // default Solaria
$tab     = $_GET['tab'] ?? 'Utama';

$stmt = $pdo->prepare("SELECT * FROM restaurants WHERE id = :id");
$stmt->execute(['id' => $restoId]);
$resto = $stmt->fetch();
if (!$resto) {
  header("Location: restaurants.php");
  exit;
}

$mStmt = $pdo->prepare("SELECT * FROM menus WHERE restaurant_id = :rid AND menu_tab = :tab ORDER BY id ASC");
$mStmt->execute(['rid' => $restoId, 'tab' => $tab]);
$menus = $mStmt->fetchAll();

$isFavorited = false;
if (isLoggedIn()) {
  $fStmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = :uid AND restaurant_id = :rid");
  $fStmt->execute(['uid' => getAuthUser()['id'], 'rid' => $restoId]);
  $isFavorited = (bool) $fStmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($resto['name']) ?> - Menu Tastify</title>
  <link rel="stylesheet" href="../../styles/index.css">
</head>
<body>
  <?php require_once __DIR__ . "/../../components/landing/header.php" ?>

  <main class="container section-block">
    <div style="display:flex; gap:28px; align-items:flex-start; margin-bottom:28px;">
      <img src="<?= htmlspecialchars($resto['image_url']) ?>" alt="<?= htmlspecialchars($resto['name']) ?>" style="width:240px; height:220px; object-fit:cover; border-radius:16px;">
      <div>
        <h1 class="section-heading"><?= htmlspecialchars($resto['name']) ?></h1>
        <div class="rating-row" style="margin:6px 0 12px; font-size:15px;">
          <span class="star">★★★★☆</span> <?= number_format($resto['rating'], 1) ?>/5
        </div>
        <div class="category-pills" style="margin-bottom:14px;">
          <?php if ($resto['is_halal']): ?><span class="pill-btn">Halal</span><?php endif; ?>
          <span class="pill-btn"><?= htmlspecialchars($resto['category_type']) ?></span>
          <span class="pill-btn"><?= htmlspecialchars($resto['cuisine_tag']) ?></span>
        </div>
        <p style="font-size:14px; margin-bottom:6px;">📍 <?= htmlspecialchars($resto['address']) ?></p>
        <p style="font-size:14px; margin-bottom:14px;">🕒 <?= htmlspecialchars($resto['open_hours']) ?></p>

        <div style="display:flex; gap:12px;">
          <a href="https://maps.google.com/?q=<?= urlencode($resto['address']) ?>" target="_blank" class="pill-btn">🗺️ VIEW LOCATION</a>
          <form method="POST" action="../../actions/favorites/toggle.php">
            <input type="hidden" name="restaurant_id" value="<?= $resto['id'] ?>">
            <button type="submit" class="pill-btn <?= $isFavorited ? 'active' : '' ?>">
              <?= $isFavorited ? '❤️ SAVED IN FAVORITES' : '🤍 ADD TO FAVORITES LIST' ?>
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- TABS MENU -->
    <div style="display:flex; gap:24px; border-bottom:1px solid var(--line); margin-bottom:16px;">
      <?php foreach (['Utama', 'Minuman', 'Dessert', 'Cemilan'] as $t): ?>
        <a href="menu-detail.php?restaurant_id=<?= $restoId ?>&tab=<?= $t ?>"
           class="pill-btn <?= $tab === $t ? 'active' : '' ?>" style="border-bottom-left-radius:0; border-bottom-right-radius:0;">
          <?= $t ?>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="card">
      <?php if (empty($menus)): ?>
        <p class="empty">Belum ada menu pada kategori tab <strong><?= htmlspecialchars($tab) ?></strong>.</p>
      <?php else: ?>
        <?php foreach ($menus as $m): ?>
          <div style="display:flex; justify-content:space-between; align-items:center; padding:14px 0; border-bottom:1px solid var(--line);">
            <div style="display:flex; gap:16px; align-items:center;">
              <img src="<?= htmlspecialchars($m['image_url']) ?>" alt="<?= htmlspecialchars($m['name']) ?>" style="width:90px; height:64px; object-fit:cover; border-radius:10px;">
              <div>
                <h4><?= htmlspecialchars($m['name']) ?></h4>
                <p class="section-sub" style="margin:0;"><?= htmlspecialchars($m['description'] ?? '') ?></p>
              </div>
            </div>
            <div style="display:flex; align-items:center; gap:14px;">
              <strong>Rp<?= number_format($m['price'], 0, ',', '.') ?></strong>
              <span style="background:#000; color:#fff; width:24px; height:24px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center;">+</span>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </main>

  <?php require_once __DIR__ . "/../../components/landing/footer.php" ?>
</body>
</html>