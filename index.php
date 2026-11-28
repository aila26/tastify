<?php
require_once __DIR__ . "/repositories/menu-repository.php";
require_once __DIR__ . "/repositories/restaurant-repository.php";

$title = "Tastify - Temukan Rasa Favoritmu";

$maxBudget = isset($_GET['budget']) && $_GET['budget'] !== '' ? intval($_GET['budget']) : 100000;
$selectedCategory = $_GET['category_type'] ?? '';
$restaurants = getRestaurants($maxBudget, $selectedCategory);

$trendingMenus = getTrendingMenus(6);

$searchQuery = trim($_GET['search'] ?? '');
$dietaryFilters = [
  'search'         => $searchQuery,
  'max_price'      => isset($_GET['budget']) ? $maxBudget : null,
  'category_type'  => $selectedCategory,
  'is_halal'       => isset($_GET['halal']) ? 1 : 0,
  'is_vegan'       => isset($_GET['vegan']) ? 1 : 0,
  'is_vegetarian'  => isset($_GET['vegetarian']) ? 1 : 0,
  'is_gluten_free' => isset($_GET['gluten_free']) ? 1 : 0,
];

$hasActiveFilter = $searchQuery !== '' || isset($_GET['halal']) || isset($_GET['vegan']) || isset($_GET['vegetarian']) || isset($_GET['gluten_free']);
$filteredMenus = $hasActiveFilter ? getMenus($dietaryFilters) : [];

$randomMenu = isset($_GET['random']) ? getRandomMenu() : null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="styles/index.css">
</head>

<body>
  <?php require_once __DIR__ . "/components/landing/header.php" ?>

  <section class="hero-banner" id="search-bar">
    <div class="hero-overlay">
      <h1>Temukan Rasa Favoritmu</h1>
      <p>Jelajahi berbagai restoran, menu, dan tempat makan terbaik di sekitarmu</p>

      <form action="index.php#hasil-filter" method="GET" class="hero-search-form">
        <span class="search-icon">🔍</span>
        <input type="text" name="search" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Cari restoran, makanan, atau lokasi...">
      </form>
    </div>
  </section>

  <section class="container quick-cards" id="features">
    <a href="index.php?random=1#random-result" class="quick-card">
      <div class="qc-icon">🎲</div>
      <div>
        <h3>RANDOM FOOD PICKER</h3>
        <p>Spin &amp; Get Food</p>
      </div>
    </a>

    <a href="#budget-section" class="quick-card">
      <div class="qc-icon">👛</div>
      <div>
        <h3>BUDGET SLIDER</h3>
        <p>Find By Price</p>
      </div>
    </a>

    <a href="pages/menus/index.php" class="quick-card">
      <div class="qc-icon">🍔</div>
      <div>
        <h3>FOOD CHALLENGE</h3>
        <p>Earn Badges &amp; Points</p>
      </div>
    </a>
  </section>

  <?php if ($randomMenu): ?>
    <section class="container" id="random-result">
      <div class="random-box">
        <div>
          <span class="badge">🎲 Rekomendasi Acak Untukmu!</span>
          <h3><?= htmlspecialchars($randomMenu['name']) ?> — <?= htmlspecialchars($randomMenu['restaurant_name']) ?></h3>
          <p>Harga: Rp <?= number_format($randomMenu['price'], 0, ',', '.') ?> | Rating: ⭐ <?= number_format($randomMenu['rating'], 1, ',', '.') ?></p>
        </div>
        <a href="index.php?random=1#random-result" class="btn btn-primary">Spin Lagi</a>
      </div>
    </section>
  <?php endif; ?>

  <section class="container section-block" id="trending">
    <h2 class="section-title">🔥 TRENDING FOOD</h2>

    <div class="grid-3">
      <?php foreach ($trendingMenus as $menu): ?>
        <div class="food-card">
          <img src="<?= htmlspecialchars($menu['image_url']) ?>" alt="<?= htmlspecialchars($menu['name']) ?>">
          <div class="food-card-body">
            <h4><?= htmlspecialchars($menu['name']) ?></h4>
            <div class="rating-row">
              <span class="star">★</span> <?= number_format($menu['rating'], 1, ',', '.') ?>
              <span class="muted-small">• <?= htmlspecialchars($menu['restaurant_name']) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="container section-block" id="budget-section">
    <h2 class="section-heading">Look for Food Options Based on Budget</h2>
    <p class="section-sub">Adjust your budget and explore the best delicious food options around you.</p>

    <form action="index.php#budget-section" method="GET" class="budget-form">
      <div class="budget-label">Rp 0 - Rp <span id="budgetValue"><?= number_format($maxBudget, 0, ',', '.') ?></span></div>
      <input type="range" name="budget" id="budgetSlider" min="15000" max="250000" step="5000" value="<?= $maxBudget ?>" onchange="this.form.submit()">

      <div class="category-pills">
        <button type="submit" name="category_type" value="" class="pill-btn <?= $selectedCategory === '' ? 'active' : '' ?>">All</button>
        <button type="submit" name="category_type" value="Heavy Food" class="pill-btn <?= $selectedCategory === 'Heavy Food' ? 'active' : '' ?>">Heavy Food</button>
        <button type="submit" name="category_type" value="Drinks" class="pill-btn <?= $selectedCategory === 'Drinks' ? 'active' : '' ?>">Drinks</button>
        <button type="submit" name="category_type" value="Dessert" class="pill-btn <?= $selectedCategory === 'Dessert' ? 'active' : '' ?>">Dessert</button>
      </div>
    </form>

    <h3 class="sub-heading" id="restaurants">Recommended Restaurants</h3>
    <div class="grid-4">
      <?php if (empty($restaurants)): ?>
        <p class="empty">Tidak ada restoran yang sesuai dengan budget tersebut.</p>
      <?php else: ?>
        <?php foreach ($restaurants as $resto): ?>
          <div class="resto-card">
            <img src="<?= htmlspecialchars($resto['image_url']) ?>" alt="<?= htmlspecialchars($resto['name']) ?>">
            <div class="resto-card-body">
              <h4><?= htmlspecialchars($resto['name']) ?></h4>
              <p class="price-range">Rp <?= number_format($resto['price_min'], 0, ',', '.') ?> - Rp<?= number_format($resto['price_max'], 0, ',', '.') ?></p>
              <div class="rating-row">
                <span class="star">★</span> <?= number_format($resto['rating'], 1, ',', '.') ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <section class="container section-block" id="dietary">
    <h2 class="section-title">FILTER YOUR FOOD</h2>
    <p class="section-sub">Customize your meal options. Set the dietary filters below to find the dishes best suited to your health and lifestyle.</p>

    <form action="index.php#hasil-filter" method="GET" class="dietary-wrapper">
      <div class="dietary-left">
        <div class="dietary-grid">
          <label class="dietary-card">
            <input type="checkbox" name="halal" value="1" <?= isset($_GET['halal']) ? 'checked' : '' ?>>
            <span class="diet-badge">حلال</span>
            <span>Halal Verification</span>
          </label>

          <label class="dietary-card">
            <input type="checkbox" name="vegan" value="1" <?= isset($_GET['vegan']) ? 'checked' : '' ?>>
            <span class="diet-badge">🌿</span>
            <span>Vegan</span>
          </label>

          <label class="dietary-card">
            <input type="checkbox" name="vegetarian" value="1" <?= isset($_GET['vegetarian']) ? 'checked' : '' ?>>
            <span class="diet-badge">🥗</span>
            <span>Vegetarian</span>
          </label>

          <label class="dietary-card">
            <input type="checkbox" name="gluten_free" value="1" <?= isset($_GET['gluten_free']) ? 'checked' : '' ?>>
            <span class="diet-badge">🌾</span>
            <span>Gluten Free</span>
          </label>
        </div>

        <div class="dietary-submit">
          <button type="submit" class="btn-apply">APPLY FILTER</button>
        </div>
      </div>

      <div class="dietary-right">
        <div class="salad-frame">
          <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600" alt="Healthy Salad Bowl">
        </div>
      </div>
    </form>

    <?php if ($hasActiveFilter): ?>
      <div id="hasil-filter" class="filter-results">
        <h3>Hasil Pencarian &amp; Filter Menu (<?= count($filteredMenus) ?> menu ditemukan)</h3>
        <?php if (empty($filteredMenus)): ?>
          <p class="empty">Tidak ada menu yang cocok dengan kriteria filter kamu.</p>
        <?php else: ?>
          <div class="grid-3">
            <?php foreach ($filteredMenus as $menu): ?>
              <div class="food-card">
                <img src="<?= htmlspecialchars($menu['image_url']) ?>" alt="<?= htmlspecialchars($menu['name']) ?>">
                <div class="food-card-body">
                  <h4><?= htmlspecialchars($menu['name']) ?></h4>
                  <p class="price-range"><?= htmlspecialchars($menu['restaurant_name']) ?> • Rp <?= number_format($menu['price'], 0, ',', '.') ?></p>
                  <div class="rating-row">
                    <span class="star">★</span> <?= number_format($menu['rating'], 1, ',', '.') ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </section>

  <?php require_once __DIR__ . "/components/landing/footer.php" ?>

  <script>
    const slider = document.getElementById('budgetSlider');
    const output = document.getElementById('budgetValue');
    if (slider && output) {
      slider.addEventListener('input', function () {
        output.textContent = Number(this.value).toLocaleString('id-ID');
      });
    }
  </script>
</body>

</html>