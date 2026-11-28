<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../repositories/menu-repository.php";
require_once __DIR__ . "/../../repositories/restaurant-repository.php";

$menu        = getMenu($_GET['id'] ?? 0);
$restaurants = getRestaurants();
$errors      = $_SESSION['errors'] ?? [];
$old         = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$data = $old ?: $menu;

$pageTitle    = "Edit Menu";
$pageSubtitle = "Perbarui detail menu makanan";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Menu - Tastify</title>
  <link rel="stylesheet" href="../../styles/base.css">
  <link rel="stylesheet" href="../../styles/components/sidebar.css">
  <link rel="stylesheet" href="../../styles/components/header.css">
  <link rel="stylesheet" href="../../styles/components/forms.css">
</head>

<body>
  <div class="layout">
    <?php require_once __DIR__ . "/../../components/admin/sidebar.php" ?>

    <main class="main">
      <?php require_once __DIR__ . "/../../components/admin/topbar.php" ?>

      <div class="content">
        <form method="POST" action="../../actions/menus/update.php" class="card">
          <input type="hidden" name="id" value="<?= htmlspecialchars($menu['id']) ?>">

          <div class="form-group">
            <label for="restaurant_id">Restoran</label>
            <select id="restaurant_id" name="restaurant_id">
              <?php foreach ($restaurants as $resto): ?>
                <option value="<?= $resto['id'] ?>" <?= ($data['restaurant_id'] ?? '') == $resto['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($resto['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="name">Nama Menu</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($data['name'] ?? '') ?>">
            <?php if (!empty($errors['name'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['name']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="category_type">Kategori</label>
            <select id="category_type" name="category_type">
              <?php foreach (['Heavy Food', 'Drinks', 'Dessert'] as $cat): ?>
                <option value="<?= $cat ?>" <?= ($data['category_type'] ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="price">Harga (Rp)</label>
            <input type="number" id="price" name="price" value="<?= htmlspecialchars($data['price'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label for="rating">Rating (0.0 - 5.0)</label>
            <input type="text" id="rating" name="rating" value="<?= htmlspecialchars($data['rating'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label for="image_url">URL Gambar Makanan</label>
            <input type="text" id="image_url" name="image_url" value="<?= htmlspecialchars($data['image_url'] ?? '') ?>">
          </div>

          <div class="form-group checkbox-group">
            <label><input type="checkbox" name="is_trending" value="1" <?= !empty($data['is_trending']) ? 'checked' : '' ?>> 🔥 Trending Food</label>
            <label><input type="checkbox" name="is_halal" value="1" <?= !empty($data['is_halal']) ? 'checked' : '' ?>> Halal Verification</label>
            <label><input type="checkbox" name="is_vegan" value="1" <?= !empty($data['is_vegan']) ? 'checked' : '' ?>> Vegan</label>
            <label><input type="checkbox" name="is_vegetarian" value="1" <?= !empty($data['is_vegetarian']) ? 'checked' : '' ?>> Vegetarian</label>
            <label><input type="checkbox" name="is_gluten_free" value="1" <?= !empty($data['is_gluten_free']) ? 'checked' : '' ?>> Gluten Free</label>
          </div>

          <div class="form-actions">
            <a href="index.php" class="btn btn-outline">Batal</a>
            <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </main>
  </div>
</body>

</html>