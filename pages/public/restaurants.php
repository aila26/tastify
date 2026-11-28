<?php
require_once __DIR__ . "/../../config/database.php";

$search   = trim($_GET['search'] ?? '');
$category = $_GET['category_type'] ?? '';
$budget   = isset($_GET['budget']) && $_GET['budget'] !== '' ? intval($_GET['budget']) : 550000;
$sort     = $_GET['sort'] ?? 'popular';

$sql = "SELECT * FROM restaurants WHERE price_min <= :budget";
$params = ['budget' => $budget];

if ($search !== '') {
  $sql .= " AND (name LIKE :search OR address LIKE :search OR cuisine_tag LIKE :search)";
  $params['search'] = "%$search%";
}
if ($category !== '') {
  $sql .= " AND category_type = :cat";
  $params['cat'] = $category;
}

if ($sort === 'rating') {
  $sql .= " ORDER BY rating DESC";
} elseif ($sort === 'price_low') {
  $sql .= " ORDER BY price_min ASC";
} else {
  $sql .= " ORDER BY popularity_score DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$restaurants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Restaurants - Tastify</title>
  <link rel="stylesheet" href="../../styles/index.css">
</head>
<body>
  <?php require_once __DIR__ . "/../../components/landing/header.php" ?>

  <main class="container section-block">
    <h1 class="section-heading">RESTAURANTS</h1>
    <p class="section-sub">Find the best restaurants to suit your taste</p>

    <form method="GET" action="restaurants.php">
      <div class="hero-search-form" style="max-width:100%; border:1px solid #cbd5e1; margin-bottom:20px;">
        <span class="search-icon">🔍</span>
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari restoran, makanan, atau lokasi...">
      </div>

      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:24px;">
        <div class="category-pills">
          <button type="submit" name="category_type" value="Heavy Food" class="pill-btn <?= $category === 'Heavy Food' ? 'active' : '' ?>">Heavy Food</button>
          <button type="submit" name="category_type" value="Drinks" class="pill-btn <?= $category === 'Drinks' ? 'active' : '' ?>">Drinks</button>
          <button type="submit" name="category_type" value="Dessert" class="pill-btn <?= $category === 'Dessert' ? 'active' : '' ?>">Dessert</button>
          <?php if ($category !== ''): ?>
            <a href="restaurants.php" class="btn btn-outline">Reset</a>
          <?php endif; ?>
        </div>

        <div>
          <strong>BUDGET:</strong> Max Rp <?= number_format($budget, 0, ',', '.') ?><br>
          <input type="range" name="budget" min="15000" max="550000" step="5000" value="<?= $budget ?>" onchange="this.form.submit()">
          <select name="sort" onchange="this.form.submit()" style="width:auto; padding:6px 10px;">
            <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Sort By: Popular</option>
            <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Sort By: Highest Rating</option>
            <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Sort By: Lowest Price</option>
          </select>
        </div>
      </div>
    </form>

    <div class="grid-3">
      <?php foreach ($restaurants as $resto): ?>
        <a href="menu-detail.php?restaurant_id=<?= $resto['id'] ?>" class="resto-card">
          <img src="<?= htmlspecialchars($resto['image_url']) ?>" alt="<?= htmlspecialchars($resto['name']) ?>">
          <div class="resto-card-body">
            <h4><?= htmlspecialchars($resto['name']) ?></h4>
            <div style="display:flex; justify-content:space-between; align-items:center;">
              <p class="price-range">Rp<?= number_format($resto['price_min'], 0, ',', '.') ?> - Rp<?= number_format($resto['price_max'], 0, ',', '.') ?></p>
              <span class="rating-row"><span class="star">★</span> <?= number_format($resto['rating'], 1) ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </main>

  <?php require_once __DIR__ . "/../../components/landing/footer.php" ?>
</body>
</html>