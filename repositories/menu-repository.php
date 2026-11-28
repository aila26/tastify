<?php
require_once __DIR__ . "/../config/database.php";

function getMenus($filters = [])
{
  global $pdo;
  $sql = "SELECT menus.*, restaurants.name AS restaurant_name
          FROM menus
          JOIN restaurants ON menus.restaurant_id = restaurants.id
          WHERE 1=1";
  $params = [];

  if (!empty($filters['search'])) {
    $sql .= " AND (menus.name LIKE :search OR restaurants.name LIKE :search)";
    $params['search'] = '%' . $filters['search'] . '%';
  }
  if (!empty($filters['category_type'])) {
    $sql .= " AND menus.category_type = :category_type";
    $params['category_type'] = $filters['category_type'];
  }
  if (!empty($filters['max_price'])) {
    $sql .= " AND menus.price <= :max_price";
    $params['max_price'] = intval($filters['max_price']);
  }
  if (!empty($filters['is_halal'])) {
    $sql .= " AND menus.is_halal = 1";
  }
  if (!empty($filters['is_vegan'])) {
    $sql .= " AND menus.is_vegan = 1";
  }
  if (!empty($filters['is_vegetarian'])) {
    $sql .= " AND menus.is_vegetarian = 1";
  }
  if (!empty($filters['is_gluten_free'])) {
    $sql .= " AND menus.is_gluten_free = 1";
  }

  $sql .= " ORDER BY menus.is_trending DESC, menus.rating DESC, menus.id ASC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  return $stmt->fetchAll();
}

function getTrendingMenus($limit = 6)
{
  global $pdo;
  $limit = intval($limit);
  $stmt = $pdo->query("SELECT menus.*, restaurants.name AS restaurant_name
                       FROM menus
                       JOIN restaurants ON menus.restaurant_id = restaurants.id
                       WHERE menus.is_trending = 1
                       ORDER BY menus.rating DESC
                       LIMIT $limit");
  $results = $stmt->fetchAll();

  if (empty($results)) {
    $stmt = $pdo->query("SELECT menus.*, restaurants.name AS restaurant_name
                         FROM menus
                         JOIN restaurants ON menus.restaurant_id = restaurants.id
                         ORDER BY menus.rating DESC
                         LIMIT $limit");
    return $stmt->fetchAll();
  }

  return $results;
}

function getRandomMenu()
{
  global $pdo;
  $stmt = $pdo->query("SELECT menus.*, restaurants.name AS restaurant_name
                       FROM menus
                       JOIN restaurants ON menus.restaurant_id = restaurants.id
                       ORDER BY RAND() LIMIT 1");
  return $stmt->fetch();
}

function getMenu($id)
{
  global $pdo;
  $stmt = $pdo->prepare("SELECT * FROM menus WHERE id = :id");
  $stmt->execute(['id' => $id]);
  $menu = $stmt->fetch();

  if (!$menu) {
    header("Location: ../menus/index.php");
    exit;
  }
  return $menu;
}