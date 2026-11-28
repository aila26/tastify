<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../config/database.php";

if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
  try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("DELETE FROM restaurants WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    $pdo->commit();
    header('Location: ../../pages/restaurants/index.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    if ($e->getCode() === '23000') {
      $_SESSION['errors'] = ['delete' => "Restoran masih memiliki daftar menu, hapus menu terkait terlebih dahulu"];
      header('Location: ../../pages/restaurants/index.php');
      exit;
    }
    throw $e;
  }
}