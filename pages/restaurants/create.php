<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);

$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$pageTitle    = "Tambah Restoran";
$pageSubtitle = "Lengkapi data restoran baru";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Restoran - Tastify</title>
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
        <form method="POST" action="../../actions/restaurants/store.php" class="card">
          <div class="form-group">
            <label for="name">Nama Restoran</label>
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
            <?php if (!empty($errors['category_type'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['category_type']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="price_min">Harga Minimum (Rp)</label>
            <input type="number" id="price_min" name="price_min" value="<?= htmlspecialchars($old['price_min'] ?? '20000') ?>">
            <?php if (!empty($errors['price_min'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['price_min']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="price_max">Harga Maksimum (Rp)</label>
            <input type="number" id="price_max" name="price_max" value="<?= htmlspecialchars($old['price_max'] ?? '70000') ?>">
            <?php if (!empty($errors['price_max'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['price_max']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="rating">Rating (0.0 - 5.0)</label>
            <input type="text" id="rating" name="rating" value="<?= htmlspecialchars($old['rating'] ?? '4.6') ?>">
            <?php if (!empty($errors['rating'])): ?>
              <p class="error-text"><?= htmlspecialchars($errors['rating']) ?></p>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="image_url">URL Gambar Restoran</label>
            <input type="text" id="image_url" name="image_url" placeholder="https://..." value="<?= htmlspecialchars($old['image_url'] ?? '') ?>">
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