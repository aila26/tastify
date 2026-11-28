<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../config/database.php";

if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
  try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("DELETE FROM menus WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    $pdo->commit();
    header('Location: ../../pages/menus/index.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }
}