<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/restaurant-repository.php";

$restaurants = getRestaurants();
$errors      = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

$isAdmin = hasRole(['admin']);

$pageTitle    = "Manajemen Restoran";
$pageSubtitle = "Kelola daftar restoran rekomendasi Tastify";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restoran - Tastify</title>
  <link rel="stylesheet" href="../../styles/base.css">
  <link rel="stylesheet" href="../../styles/components/sidebar.css">
  <link rel="stylesheet" href="../../styles/components/header.css">
  <link rel="stylesheet" href="../../styles/pages/management.css">
</head>

<body>
  <div class="layout">
    <?php require_once __DIR__ . "/../../components/admin/sidebar.php" ?>

    <main class="main">
      <?php require_once __DIR__ . "/../../components/admin/topbar.php" ?>

      <div class="content">
        <?php if (!empty($errors['delete'])): ?>
          <div class="alert alert-error"><?= htmlspecialchars($errors['delete']) ?></div>
        <?php endif; ?>

        <?php if ($isAdmin): ?>
          <div class="toolbar">
            <a href="create.php" class="btn btn-primary">+ Tambah Restoran</a>
          </div>
        <?php endif; ?>

        <div class="card">
          <table>
            <thead>
              <tr>
                <th>Nama Restoran</th>
                <th>Kategori</th>
                <th>Kisaran Harga</th>
                <th>Rating</th>
                <?php if ($isAdmin): ?>
                  <th>Aksi</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($restaurants)): ?>
                <tr>
                  <td colspan="<?= $isAdmin ? 5 : 4 ?>" class="empty">Belum ada data restoran</td>
                </tr>
              <?php else: ?>
                <?php foreach ($restaurants as $resto): ?>
                  <tr>
                    <td><strong><?= htmlspecialchars($resto['name']) ?></strong></td>
                    <td><span class="badge"><?= htmlspecialchars($resto['category_type']) ?></span></td>
                    <td>Rp <?= number_format($resto['price_min'], 0, ',', '.') ?> - Rp <?= number_format($resto['price_max'], 0, ',', '.') ?></td>
                    <td>⭐ <?= number_format($resto['rating'], 1, ',', '.') ?></td>
                    <?php if ($isAdmin): ?>
                      <td class="actions">
                        <a href="edit.php?id=<?= $resto['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                        <a href="../../actions/restaurants/destroy.php?id=<?= $resto['id'] ?>"
                           onclick="return confirm('Yakin ingin menghapus restoran ini?')"
                           class="btn btn-danger btn-sm">Hapus</a>
                      </td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</body>

</html>