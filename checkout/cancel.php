<?php
require_once __DIR__ . '/../config.php';
$ref_id = htmlspecialchars($_GET['ref_id'] ?? '-');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran Dibatalkan - ROYSTHEA77</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #fff7ed; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 16px; }
    .card { background: #fff; padding: 28px; border-radius: 14px; max-width: 420px; width: 100%; text-align: center; border: 1px solid #fed7aa; }
    h2 { color: #b45309; margin-top: 0; }
    a { display: inline-block; margin-top: 16px; background: #ea580c; color: #fff; padding: 11px 20px; border-radius: 10px; text-decoration: none; font-weight: 700; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Pembayaran Belum Selesai</h2>
    <p>Tagihan <b><?= $ref_id ?></b> masih berstatus UNPAID. Anda dapat melanjutkannya kapan saja melalui Dashboard Member.</p>
    <a href="../user/dashboard.php">Ke Dashboard Member</a>
  </div>
</body>
</html>
