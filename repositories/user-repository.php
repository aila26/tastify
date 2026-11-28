<?php
require_once __DIR__ . "/../config/database.php";

function isEmailTaken($email)
{
  global $pdo;
  $stmt = $pdo->prepare("SELECT COUNT(id) FROM users WHERE email = :email");
  $stmt->execute(['email' => $email]);
  return $stmt->fetchColumn() > 0;
}

function getUserByEmail($email)
{
  global $pdo;
  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
  $stmt->execute(['email' => $email]);
  return $stmt->fetch();
}