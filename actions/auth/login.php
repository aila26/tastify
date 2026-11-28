<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireGuest();
require_once __DIR__ . "/../../validations/auth-validation.php";

if (isset($_POST['login']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $request = getLoginRequest($_POST);
  $errors  = validateLogin($request);

  if (empty($errors)) {
    $user = getUserByEmail($request['email']);
    if (!$user || !password_verify($request['password'], $user['password'])) {
      $errors['login'] = "Email atau Kata Sandi salah";
    }
  }

  if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    unset($request['password']);
    $_SESSION['old'] = $request;
    header('Location: ../../pages/auth/login.php');
    exit;
  }

  session_regenerate_id(true);
  $_SESSION['user'] = [
    'id'          => $user['id'],
    'name'        => $user['name'],
    'email'       => $user['email'],
    'role'        => $user['role'],
    'food_points' => $user['food_points'],
  ];

  header('Location: ../../pages/menus/index.php');
  exit;
}