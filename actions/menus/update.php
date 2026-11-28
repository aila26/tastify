<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../validations/menu-validation.php";

if (isset($_POST['update']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $pdo->beginTransaction();
    $request = getMenuRequest($_POST);
    $errors  = validateMenu($request);

    if (!empty($errors)) {
      $pdo->rollBack();
      $_SESSION['errors'] = $errors;
      $_SESSION['old']    = $request;
      header('Location: ../../pages/menus/edit.php?id=' . urlencode($request['id']));
      exit;
    }

    $stmt = $pdo->prepare("UPDATE menus SET
      restaurant_id = :restaurant_id, name = :name, category_type = :category_type,
      price = :price, rating = :rating, image_url = :image_url,
      is_trending = :is_trending, is_halal = :is_halal, is_vegan = :is_vegan,
      is_vegetarian = :is_vegetarian, is_gluten_free = :is_gluten_free
      WHERE id = :id");
    $stmt->execute([
      'id'             => intval($request['id']),
      'restaurant_id'  => intval($request['restaurant_id']),
      'name'           => $request['name'],
      'category_type'  => $request['category_type'],
      'price'          => intval($request['price']),
      'rating'         => floatval($request['rating']),
      'image_url'      => $request['image_url'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600',
      'is_trending'    => $request['is_trending'],
      'is_halal'       => $request['is_halal'],
      'is_vegan'       => $request['is_vegan'],
      'is_vegetarian'  => $request['is_vegetarian'],
      'is_gluten_free' => $request['is_gluten_free'],
    ]);

    $pdo->commit();
    header('Location: ../../pages/menus/index.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}