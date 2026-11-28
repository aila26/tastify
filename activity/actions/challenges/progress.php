<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
require_once __DIR__ . "/../../config/database.php";

if (isset($_POST['challenge_id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $userId = getAuthUser()['id'];
  $challengeId = intval($_POST['challenge_id']);

  try {
    $pdo->beginTransaction();

    $cStmt = $pdo->prepare("SELECT * FROM challenges WHERE id = :id");
    $cStmt->execute(['id' => $challengeId]);
    $challenge = $cStmt->fetch();

    if ($challenge) {
      $ucStmt = $pdo->prepare("SELECT * FROM user_challenges WHERE user_id = :uid AND challenge_id = :cid");
      $ucStmt->execute(['uid' => $userId, 'cid' => $challengeId]);
      $uc = $ucStmt->fetch();

      $newProgress = ($uc ? $uc['current_progress'] : 0) + 1;
      $isDone = $newProgress >= $challenge['target_count'];
      $status = $isDone ? 'completed' : 'active';

      if ($uc) {
        $upd = $pdo->prepare("UPDATE user_challenges SET current_progress = :prog, status = :st WHERE id = :id");
        $upd->execute(['prog' => min($newProgress, $challenge['target_count']), 'st' => $status, 'id' => $uc['id']]);
      } else {
        $ins = $pdo->prepare("INSERT INTO user_challenges (user_id, challenge_id, current_progress, status) VALUES (:uid, :cid, 1, :st)");
        $ins->execute(['uid' => $userId, 'cid' => $challengeId, 'st' => $status]);
      }

      if ($isDone && (!$uc || $uc['status'] !== 'completed')) {
        $addPts = $pdo->prepare("UPDATE users SET food_points = food_points + :pts WHERE id = :uid");
        $addPts->execute(['pts' => $challenge['reward_points'], 'uid' => $userId]);

        $log = $pdo->prepare("INSERT INTO point_activities (user_id, activity_name, points_earned) VALUES (:uid, :act, :pts)");
        $log->execute([
          'uid' => $userId,
          'act' => 'Complete challenge: ' . $challenge['title'],
          'pts' => $challenge['reward_points']
        ]);
      }
    }

    $pdo->commit();
  } catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
  }

  header("Location: ../../pages/public/challenges.php");
  exit;
}