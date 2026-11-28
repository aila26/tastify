<?php
require_once __DIR__ . "/../config/database.php";

function getRestaurants($maxBudget = null, $category = null)
{
  global $pdo;
  $sql = "SELECT * FROM restaurants WHERE 1=1";
  $params = [];

  if ($maxBudget !== null && $maxBudget !== '') {
    $sql .= " AND price_min <= :max_budget";
    $params['max_budget'] = intval($maxBudget);
  }
  if ($category !== null && $category !== '') {
    $sql .= " AND category_type = :category_type";
    $params['category_type'] = $category;
  }

  $sql .= " ORDER BY rating DESC, id ASC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  return $stmt->fetchAll();
}

function getRestaurant($id)
{
  global $pdo;
  $stmt = $pdo->prepare("SELECT * FROM restaurants WHERE id = :id");
  $stmt->execute(['id' => $id]);
  $restaurant = $stmt->fetch();

  if (!$restaurant) {
    header("Location: ../restaurants/index.php");
    exit;
  }
  return $restaurant;
}

function isRestaurantExists($id)
{
  global $pdo;
  $stmt = $pdo->prepare("SELECT COUNT(id) FROM restaurants WHERE id = :id");
  $stmt->execute(['id' => $id]);
  return $stmt->fetchColumn() > 0;
}

function isRestaurantNameTaken($name, $ignoreId = 0)
{
  global $pdo;
  $stmt = $pdo->prepare("SELECT COUNT(id) FROM restaurants WHERE name = :name AND id != :id");
  $stmt->execute([
    'name' => $name,
    'id'   => intval($ignoreId),
  ]);
  return $stmt->fetchColumn() > 0;
}