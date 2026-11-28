<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireGuest();

$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - Tastify</title>
  <link rel="stylesheet" href="../../styles/base.css">
  <link rel="stylesheet" href="../../styles/components/forms.css">
  <link rel="stylesheet" href="../../styles/pages/auth.css">
</head>

<body class="center-page">
  <div class="card auth-card">
    <h1>Buat Akun Tastify</h1>

    <form method="POST" action="../../actions/auth/register.php">
      <div class="form-group">
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
        <?php if (!empty($errors['name'])): ?>
          <p class="error-text"><?= htmlspecialchars($errors['name']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
        <?php if (!empty($errors['email'])): ?>
          <p class="error-text"><?= htmlspecialchars($errors['email']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password">
        <?php if (!empty($errors['password'])): ?>
          <p class="error-text"><?= htmlspecialchars($errors['password']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="password_confirmation">Ulangi Kata Sandi</label>
        <input type="password" id="password_confirmation" name="password_confirmation">
        <?php if (!empty($errors['password_confirmation'])): ?>
          <p class="error-text"><?= htmlspecialchars($errors['password_confirmation']) ?></p>
        <?php endif; ?>
      </div>

      <button name="register" type="submit" class="btn btn-primary btn-block">Daftar</button>
    </form>

    <p class="auth-link">Sudah punya akun? <a href="login.php">Masuk</a></p>
  </div>
</body>

</html>