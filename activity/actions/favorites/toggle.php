<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../config/database.php";

if (isset($_POST['restaurant_id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $userId = getAuthUser()['id'];
  $restoId = intval($_POST['restaurant_id']);

  $check = $pdo->prepare("SELECT id FROM favorites WHERE user_id = :uid AND restaurant_id = :rid");
  $check->execute(['uid' => $userId, 'rid' => $restoId]);

  if ($check->fetch()) {
    $del = $pdo->prepare("DELETE FROM favorites WHERE user_id = :uid AND restaurant_id = :rid");
    $del->execute(['uid' => $userId, 'rid' => $restoId]);
  } else {
    $ins = $pdo->prepare("INSERT INTO favorites (user_id, restaurant_id) VALUES (:uid, :rid)");
    $ins->execute(['uid' => $userId, 'rid' => $restoId]);
  }

  header("Location: ../../pages/public/menu-detail.php?restaurant_id=" . $restoId);
  exit;
}