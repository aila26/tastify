<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../repositories/restaurant-repository.php";

$restaurants = getRestaurants();
$errors      = $_SESSION['errors'] ?? [];
$old         = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$pageTitle    = "Tambah Menu";
$pageSubtitle = "Tambahkan hidangan baru ke restoran";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Menu - Tastify</title>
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
        <form method="POST" action="../../actions/menus/store.php" class="card">
          <div class="form-group">
            <label for="restaurant_id">Restoran</label>
            <select id="restaurant_id" name="restaurant_id">
              <option value="">-- Pilih Restoran --</option>
              <?php foreach ($restaurants as $resto): ?>
                <option value="<?= $resto['id'] ?>" <?= ($old['restaurant_id'] ?? '') == $resto['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($resto['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['restaurant_id'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['restaurant_id']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="name">Nama Menu</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
            <?php if (!empty($errors['name'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['name']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="category_type">Kategori</label>
            <select id="category_type" name="category_type">
              <?php foreach (['Heavy Food', 'Drinks', 'Dessert'] as $cat): ?>
                <option value="<?= $cat ?>" <?= ($old['category_type'] ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="price">Harga (Rp)</label>
            <input type="number" id="price" name="price" value="<?= htmlspecialchars($old['price'] ?? '35000') ?>">
            <?php if (!empty($errors['price'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['price']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="rating">Rating (0.0 - 5.0)</label>
            <input type="text" id="rating" name="rating" value="<?= htmlspecialchars($old['rating'] ?? '4.5') ?>">
          </div>

          <div class="form-group">
            <label for="image_url">URL Gambar Makanan</label>
            <input type="text" id="image_url" name="image_url" placeholder="https://..." value="<?= htmlspecialchars($old['image_url'] ?? '') ?>">
          </div>

          <div class="form-group checkbox-group">
            <label><input type="checkbox" name="is_trending" value="1" <?= !empty($old['is_trending']) ? 'checked' : '' ?>> 🔥 Trending Food</label>
            <label><input type="checkbox" name="is_halal" value="1" <?= !empty($old['is_halal']) ? 'checked' : '' ?>> Halal Verification</label>
            <label><input type="checkbox" name="is_vegan" value="1" <?= !empty($old['is_vegan']) ? 'checked' : '' ?>> Vegan</label>
            <label><input type="checkbox" name="is_vegetarian" value="1" <?= !empty($old['is_vegetarian']) ? 'checked' : '' ?>> Vegetarian</label>
            <label><input type="checkbox" name="is_gluten_free" value="1" <?= !empty($old['is_gluten_free']) ? 'checked' : '' ?>> Gluten Free</label>
          </div>

          <div class="form-actions">
            <a href="index.php" class="btn btn-outline">Batal</a>
            <button type="submit" name="store" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </main>
  </div>
</body>

</html>