<?php
require_once __DIR__ . "/../config/database.php";

function getUserPointSummary($userId)
{
  global $pdo;
  $stmt = $pdo->prepare("SELECT id, name, food_points, level_name, next_level_points FROM users WHERE id = :id");
  $stmt->execute(['id' => $userId]);
  return $stmt->fetch();
}

function getUserBadges($userId)
{
  global $pdo;
  $stmt = $pdo->prepare("
    SELECT b.*
    FROM badges b
    JOIN user_badges ub ON b.id = ub.badge_id
    WHERE ub.user_id = :user_id
    ORDER BY ub.id ASC
  ");
  $stmt->execute(['user_id' => $userId]);
  return $stmt->fetchAll();
}

function getRecentActivities($userId, $limit = 5)
{
  global $pdo;
  $stmt = $pdo->prepare("
    SELECT * FROM point_activities
    WHERE user_id = :user_id
    ORDER BY id DESC
    LIMIT :limit
  ");
  $stmt->bindValue(':user_id', intval($userId), PDO::PARAM_INT);
  $stmt->bindValue(':limit', intval($limit), PDO::PARAM_INT);
  $stmt->execute();
  return $stmt->fetchAll();
}