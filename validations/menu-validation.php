<?php
require_once __DIR__ . "/../repositories/restaurant-repository.php";

function getMenuRequest($request)
{
  return [
    'id'             => trim(htmlspecialchars($request['id'] ?? '')),
    'restaurant_id'  => trim(htmlspecialchars($request['restaurant_id'] ?? '')),
    'name'           => trim(htmlspecialchars($request['name'] ?? '')),
    'category_type'  => trim(htmlspecialchars($request['category_type'] ?? 'Heavy Food')),
    'price'          => trim(htmlspecialchars($request['price'] ?? '0')),
    'rating'         => trim(htmlspecialchars($request['rating'] ?? '4.5')),
    'image_url'      => trim(htmlspecialchars($request['image_url'] ?? '')),
    'is_trending'    => isset($request['is_trending']) ? 1 : 0,
    'is_halal'       => isset($request['is_halal']) ? 1 : 0,
    'is_vegan'       => isset($request['is_vegan']) ? 1 : 0,
    'is_vegetarian'  => isset($request['is_vegetarian']) ? 1 : 0,
    'is_gluten_free' => isset($request['is_gluten_free']) ? 1 : 0,
  ];
}

function validateMenu($request)
{
  $errors = [];

  if ($request['restaurant_id'] === '' || !isRestaurantExists($request['restaurant_id'])) {
    $errors['restaurant_id'] = "Restoran wajib dipilih";
  }

  if ($request['name'] === '') {
    $errors['name'] = "Nama menu wajib diisi";
  } elseif (mb_strlen($request['name']) > 100) {
    $errors['name'] = "Nama menu maksimal 100 karakter";
  }

  $allowedTypes = ['Heavy Food', 'Drinks', 'Dessert'];
  if (!in_array($request['category_type'], $allowedTypes)) {
    $errors['category_type'] = "Kategori makanan tidak valid";
  }

  if (!is_numeric($request['price']) || intval($request['price']) < 0) {
    $errors['price'] = "Harga menu harus berupa angka >= 0";
  }

  if (!is_numeric($request['rating']) || floatval($request['rating']) < 0 || floatval($request['rating']) > 5) {
    $errors['rating'] = "Rating harus antara 0 sampai 5";
  }

  return $errors;
}