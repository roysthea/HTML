<?php
require_once __DIR__ . '/../config.php';
$ref_id = htmlspecialchars($_GET['ref_id'] ?? '-');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran Berhasil - ROYSTHEA77</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #fff7ed; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 16px; }
    .card { background: #fff; padding: 28px; border-radius: 14px; max-width: 420px; width: 100%; text-align: center; border: 1px solid #fed7aa; }
    h2 { color: #16a34a; margin-top: 0; }
    a { display: inline-block; margin-top: 16px; background: #ea580c; color: #fff; padding: 11px 20px; border-radius: 10px; text-decoration: none; font-weight: 700; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Pembayaran Berhasil!</h2>
    <p>Transaksi <b><?= $ref_id ?></b> telah lunas dan sedang diproses.</p>
    <a href="../user/dashboard.php">Cek SN / Token / Resi di Dashboard</a>
  </div>
</body>
</html>
