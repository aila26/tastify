<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireGuest();
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../validations/auth-validation.php";

if (isset($_POST['register']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $pdo->beginTransaction();
    $request = getRegisterRequest($_POST);
    $errors  = validateRegister($request);

    if (!empty($errors)) {
      $pdo->rollBack();
      $_SESSION['errors'] = $errors;
      unset($request['password'], $request['password_confirmation']);
      $_SESSION['old'] = $request;
      header('Location: ../../pages/auth/register.php');
      exit;
    }

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, food_points) VALUES (:name, :email, :password, :role, :food_points)");
    $stmt->execute([
      'name'        => $request['name'],
      'email'       => $request['email'],
      'password'    => password_hash($request['password'], PASSWORD_BCRYPT),
      'role'        => 'member',
      'food_points' => 100,
    ]);

    $pdo->commit();
    $_SESSION['success'] = "Registrasi pengguna baru sudah berhasil! Bonus 100 Food Points ditambahkan.";
    header('Location: ../../pages/auth/login.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}