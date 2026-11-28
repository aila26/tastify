<?php
require_once __DIR__ . "/../repositories/restaurant-repository.php";

function getRestaurantRequest($request)
{
  return [
    'id'            => trim(htmlspecialchars($request['id'] ?? '')),
    'name'          => trim(htmlspecialchars($request['name'] ?? '')),
    'category_type' => trim(htmlspecialchars($request['category_type'] ?? 'Heavy Food')),
    'price_min'     => trim(htmlspecialchars($request['price_min'] ?? '0')),
    'price_max'     => trim(htmlspecialchars($request['price_max'] ?? '0')),
    'rating'        => trim(htmlspecialchars($request['rating'] ?? '4.5')),
    'image_url'     => trim(htmlspecialchars($request['image_url'] ?? '')),
  ];
}

function validateRestaurant($request, $ignoreId = 0)
{
  $errors = [];

  if ($request['name'] === '') {
    $errors['name'] = "Nama restoran wajib diisi";
  } elseif (mb_strlen($request['name']) > 100) {
    $errors['name'] = "Nama restoran maksimal 100 karakter";
  } elseif (isRestaurantNameTaken($request['name'], $ignoreId)) {
    $errors['name'] = "Nama restoran sudah digunakan";
  }

  $allowedTypes = ['Heavy Food', 'Drinks', 'Dessert'];
  if (!in_array($request['category_type'], $allowedTypes)) {
    $errors['category_type'] = "Kategori restoran tidak valid";
  }

  if (!is_numeric($request['price_min']) || intval($request['price_min']) < 0) {
    $errors['price_min'] = "Harga minimum harus berupa angka >= 0";
  }

  if (!is_numeric($request['price_max']) || intval($request['price_max']) < intval($request['price_min'])) {
    $errors['price_max'] = "Harga maksimum harus lebih besar atau sama dengan harga minimum";
  }

  if (!is_numeric($request['rating']) || floatval($request['rating']) < 0 || floatval($request['rating']) > 5) {
    $errors['rating'] = "Rating harus antara 0 sampai 5";
  }

  return $errors;
}