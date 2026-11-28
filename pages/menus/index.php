<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../repositories/menu-repository.php";

$menus   = getMenus();
$isAdmin = hasRole(['admin']);

$pageTitle    = "Manajemen Menu Makanan";
$pageSubtitle = "Kelola daftar menu, trending food, dan label dietary";
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Menu - Tastify</title>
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
        <?php if ($isAdmin): ?>
          <div class="toolbar">
            <a href="create.php" class="btn btn-primary">+ Tambah Menu</a>
          </div>
        <?php endif; ?>

        <div class="card">
          <table>
            <thead>
              <tr>
                <th>Menu</th>
                <th>Restoran</th>
                <th>Harga</th>
                <th>Rating</th>
                <th>Label Dietary</th>
                <?php if ($isAdmin): ?>
                  <th>Aksi</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($menus)): ?>
                <tr>
                  <td colspan="<?= $isAdmin ? 6 : 5 ?>" class="empty">Belum ada data menu</td>
                </tr>
              <?php else: ?>
                <?php foreach ($menus as $menu): ?>
                  <tr>
                    <td>
                      <strong><?= htmlspecialchars($menu['name']) ?></strong>
                      <?php if ($menu['is_trending']): ?>
                        <span class="badge">🔥 Trending</span>
                      <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($menu['restaurant_name']) ?></td>
                    <td>Rp <?= number_format($menu['price'], 0, ',', '.') ?></td>
                    <td>⭐ <?= number_format($menu['rating'], 1, ',', '.') ?></td>
                    <td>
                      <?php if ($menu['is_halal']): ?><span class="badge">Halal</span><?php endif; ?>
                      <?php if ($menu['is_vegan']): ?><span class="badge">Vegan</span><?php endif; ?>
                      <?php if ($menu['is_vegetarian']): ?><span class="badge">Vegetarian</span><?php endif; ?>
                      <?php if ($menu['is_gluten_free']): ?><span class="badge">Gluten Free</span><?php endif; ?>
                    </td>
                    <?php if ($isAdmin): ?>
                      <td class="actions">
                        <a href="edit.php?id=<?= $menu['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                        <a href="../../actions/menus/destroy.php?id=<?= $menu['id'] ?>"
                           onclick="return confirm('Yakin ingin menghapus menu ini?')"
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