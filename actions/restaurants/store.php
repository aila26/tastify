<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../validations/restaurant-validation.php";

if (isset($_POST['store']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $pdo->beginTransaction();
    $request = getRestaurantRequest($_POST);
    $errors  = validateRestaurant($request);

    if (!empty($errors)) {
      $pdo->rollBack();
      $_SESSION['errors'] = $errors;
      $_SESSION['old']    = $request;
      header('Location: ../../pages/restaurants/create.php');
      exit;
    }

    $stmt = $pdo->prepare("INSERT INTO restaurants (name, category_type, price_min, price_max, rating, image_url)
                           VALUES (:name, :category_type, :price_min, :price_max, :rating, :image_url)");
    $stmt->execute([
      'name'          => $request['name'],
      'category_type' => $request['category_type'],
      'price_min'     => intval($request['price_min']),
      'price_max'     => intval($request['price_max']),
      'rating'        => floatval($request['rating']),
      'image_url'     => $request['image_url'] ?: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600',
    ]);

    $pdo->commit();
    header('Location: ../../pages/restaurants/index.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}