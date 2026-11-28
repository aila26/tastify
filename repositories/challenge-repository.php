<?php
require_once __DIR__ . "/../config/database.php";

function getChallengesWithProgress($userId, $status = 'active')
{
  global $pdo;
  $stmt = $pdo->prepare("
    SELECT c.*,
           COALESCE(uc.current_progress, 0) AS current_progress,
           COALESCE(uc.status, 'active') AS user_status
    FROM challenges c
    LEFT JOIN user_challenges uc
      ON c.id = uc.challenge_id AND uc.user_id = :user_id
    WHERE COALESCE(uc.status, 'active') = :status
    ORDER BY c.is_featured DESC, c.id ASC
  ");
  $stmt->execute([
    'user_id' => $userId,
    'status'  => $status,
  ]);
  return $stmt->fetchAll();
}