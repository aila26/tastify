<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireAuth();
http_response_code(403);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Akses Ditolak - Tastify</title>
  <link rel="stylesheet" href="../../styles/base.css">
</head>

<body class="center-page">
  <div class="card text-center">
    <h1 class="big-code">403</h1>
    <p>Anda tidak memiliki izin untuk mengakses halaman ini.</p>
    <br>
    <a href="../menus/index.php" class="btn btn-primary">Kembali ke Dashboard</a>
  </div>
</body>

</html>