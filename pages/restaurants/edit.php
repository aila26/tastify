<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../repositories/restaurant-repository.php";

$restaurant = getRestaurant($_GET['id'] ?? 0);
$errors     = $_SESSION['errors'] ?? [];
$old        = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$data = $old ?: $restaurant;

$pageTitle    = "Edit Restoran";
$pageSubtitle = "Perbarui informasi restoran";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Restoran - Tastify</title>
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
        <form method="POST" action="../../actions/restaurants/update.php" class="card">
          <input type="hidden" name="id" value="<?= htmlspecialchars($restaurant['id']) ?>">

          <div class="form-group">
            <label for="name">Nama Restoran</label>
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
            <label for="price_min">Harga Minimum (Rp)</label>
            <input type="number" id="price_min" name="price_min" value="<?= htmlspecialchars($data['price_min'] ?? '') ?>">
            <?php if (!empty($errors['price_min'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['price_min']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="price_max">Harga Maksimum (Rp)</label>
            <input type="number" id="price_max" name="price_max" value="<?= htmlspecialchars($data['price_max'] ?? '') ?>">
            <?php if (!empty($errors['price_max'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['price_max']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="rating">Rating (0.0 - 5.0)</label>
            <input type="text" id="rating" name="rating" value="<?= htmlspecialchars($data['rating'] ?? '') ?>">
            <?php if (!empty($errors['rating'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['rating']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="image_url">URL Gambar Restoran</label>
            <input type="text" id="image_url" name="image_url" value="<?= htmlspecialchars($data['image_url'] ?? '') ?>">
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