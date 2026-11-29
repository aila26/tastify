<?php
require_once __DIR__ . "/../../config/database.php";

$search   = trim($_GET['search'] ?? '');
$category = $_GET['category_type'] ?? '';
$budget   = isset($_GET['budget']) && $_GET['budget'] !== '' ? intval($_GET['budget']) : 550000;
$sort     = $_GET['sort'] ?? 'popular';

$isHalal      = isset($_GET['halal']) ? 1 : 0;
$isVegan      = isset($_GET['vegan']) ? 1 : 0;
$isVegetarian = isset($_GET['vegetarian']) ? 1 : 0;
$isGlutenFree = isset($_GET['gluten_free']) ? 1 : 0;

$sql = "SELECT DISTINCT r.* FROM restaurants r
        LEFT JOIN menus m ON r.id = m.restaurant_id
        WHERE r.price_min <= :budget";
$params = ['budget' => $budget];

if ($search !== '') {
  $sql .= " AND (r.name LIKE :search OR r.address LIKE :search OR r.cuisine_tag LIKE :search OR m.name LIKE :search)";
  $params['search'] = "%$search%";
}
if ($category !== '') {
  $sql .= " AND r.category_type = :cat";
  $params['cat'] = $category;
}
if ($isHalal) {
  $sql .= " AND r.is_halal = 1";
}
if ($isVegan) {
  $sql .= " AND m.is_vegan = 1";
}
if ($isVegetarian) {
  $sql .= " AND m.is_vegetarian = 1";
}
if ($isGlutenFree) {
  $sql .= " AND m.is_gluten_free = 1";
}

if ($sort === 'rating') {
  $sql .= " ORDER BY r.rating DESC";
} elseif ($sort === 'price_low') {
  $sql .= " ORDER BY r.price_min ASC";
} else {
  $sql .= " ORDER BY r.popularity_score DESC, r.id ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$restaurants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurants - Tastify</title>
  <link rel="stylesheet" href="../../styles/index.css">
  <link rel="stylesheet" href="../../styles/pages/restaurants.css">
</head>

<body>
  <?php require_once __DIR__ . "/../../components/landing/header.php" ?>

  <main class="container resto-page">
    <h1 class="resto-page-title">RESTAURANTS</h1>
    <p class="resto-page-sub">Find the best restaurants to suit your taste</p>

    <form method="GET" action="restaurants.php" id="restoFilterForm">
      <div class="resto-search-row">
        <div class="resto-search-box">
          <span class="search-icon">🔍</span>
          <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari restoran, makanan, atau lokasi...">
        </div>
        <button type="submit" class="store-btn" title="Cari Restoran">🏪</button>
      </div>

      <div class="resto-controls-row">
        <div class="resto-cats">
          <button type="submit" name="category_type" value="<?= $category === 'Heavy Food' ? '' : 'Heavy Food' ?>" class="pill-btn <?= $category === 'Heavy Food' ? 'active' : '' ?>">Heavy Food</button>
          <button type="submit" name="category_type" value="<?= $category === 'Drinks' ? '' : 'Drinks' ?>" class="pill-btn <?= $category === 'Drinks' ? 'active' : '' ?>">Drinks</button>
          <button type="submit" name="category_type" value="<?= $category === 'Dessert' ? '' : 'Dessert' ?>" class="pill-btn <?= $category === 'Dessert' ? 'active' : '' ?>">Dessert</button>
        </div>

        <div class="resto-budget-box">
          <div class="budget-top-line">
            <span class="budget-title">BUDGET</span>
            <span class="budget-val">Rp <span id="budgetDisplay"><?= number_format($budget, 0, ',', '.') ?></span></span>
          </div>

          <input type="range" name="budget" id="restoBudgetSlider" min="10000" max="550000" step="5000" value="<?= $budget ?>">

          <div class="budget-range-labels">
            <span>Rp 10.000</span>
            <span>Rp 550.000</span>
          </div>

          <div class="filter-sort-actions">
            <button type="submit" class="btn-filter-small">Filter</button>
            <div class="sort-box">
              <span>Sort By</span>
              <span class="divider">|</span>
              <select name="sort" onchange="this.form.submit()">
                <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Popular</option>
                <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Rating</option>
                <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Lowest Price</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </form>

    <?php if (empty($restaurants)): ?>
      <p class="empty">Tidak ada restoran yang cocok dengan filter pencarianmu.</p>
    <?php else: ?>
      <div class="resto-grid-3">
        <?php foreach ($restaurants as $resto): ?>
          <a href="menu-detail.php?restaurant_id=<?= $resto['id'] ?>" class="resto-list-card">
            <img src="<?= htmlspecialchars($resto['image_url']) ?>" alt="<?= htmlspecialchars($resto['name']) ?>">
            <div class="resto-list-body">
              <h3><?= htmlspecialchars($resto['name']) ?></h3>
              <div class="resto-meta-row">
                <span class="resto-price">
                  Rp<?= number_format($resto['price_min'], 0, ',', '.') ?> - Rp<?= number_format($resto['price_max'], 0, ',', '.') ?><?= $resto['price_max'] >= 500000 ? '+' : '' ?>
                </span>
                <span class="resto-rating">
                  <span class="star">★</span> <?= number_format($resto['rating'], 1, ',', '.') ?>
                </span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

  <?php require_once __DIR__ . "/../../components/landing/footer.php" ?>

  <script>
    const rSlider = document.getElementById('restoBudgetSlider');
    const rDisplay = document.getElementById('budgetDisplay');
    if (rSlider && rDisplay) {
      rSlider.addEventListener('input', function () {
        rDisplay.textContent = Number(this.value).toLocaleString('id-ID');
      });
    }
  </script>
</body>

</html>