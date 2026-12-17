<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
requireUser();

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user_id']]);
$transactions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Member Area - ROYSTHEA77</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #fff7ed; margin: 0; color: #0f172a; }
    header { background: #ffffff; border-bottom: 1px solid #fed7aa; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; }
    header a.logo { color: #ea580c; font-size: 20px; text-decoration: none; font-weight: 800; }
    .container { max-width: 980px; margin: 24px auto; padding: 0 16px; }
    .welcome { background: #fff; padding: 20px; border-radius: 14px; border: 1px solid #e2e8f0; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
    .btn-order { background: #ea580c; color: #fff; padding: 10px 16px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 14px; }
    .table-wrap { background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    th, td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
    th { background: #f8fafc; font-weight: 700; }
    .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.76rem; font-weight: 700; display: inline-block; }
    .bg-green { background: #dcfce7; color: #15803d; }
    .bg-yellow { background: #fef9c3; color: #a16207; }
    .bg-red { background: #fee2e2; color: #b91c1c; }
    .sn-box { background: #fff7ed; border: 1px dashed #ea580c; padding: 6px 10px; border-radius: 6px; font-family: monospace; font-weight: 700; color: #9a3412; }
  </style>
</head>
<body>
  <header>
    <a class="logo" href="../index.php">ROYSTHEA77</a>
    <div style="display:flex; gap:10px; align-items:center;">
      <a href="profile.php" style="font-size:13px; color:#ea580c; font-weight:700; text-decoration:none;">Profil (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a>
      <a href="logout.php" style="background:#f1f5f9; color:#334155; padding:7px 12px; border-radius:8px; font-size:12px; text-decoration:none; font-weight:700;">Keluar</a>
    </div>
  </header>
  <div class="container">
    <div class="welcome">
      <div>
        <h2 style="margin:0 0 4px; font-size:18px;">Riwayat Transaksi, SN / Token &amp; Resi</h2>
        <p style="margin:0; color:#64748b; font-size:13px;">Pantau status pembayaran, SN digital, dan nomor resi paket fisik Anda.</p>
      </div>
      <a href="../index.php" class="btn-order">+ Transaksi Baru</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Ref ID</th><th>Produk &amp; Tujuan</th><th>Total</th><th>Status Bayar</th><th>Proses</th><th>SN / Resi</th></tr></thead>
        <tbody>
          <?php if (empty($transactions)): ?>
            <tr><td colspan="6" style="text-align:center;color:#64748b;padding:28px;">Belum ada riwayat transaksi.</td></tr>
          <?php else: ?>
            <?php foreach ($transactions as $t): ?>
            <tr>
              <td><b><?= htmlspecialchars($t['ref_id']) ?></b><br><small><?= $t['created_at'] ?></small></td>
              <td><b><?= htmlspecialchars($t['product_name']) ?></b><br><small><?= htmlspecialchars($t['target_number']) ?></small></td>
              <td><?= $t['payment_method'] === 'PAYPAL_USD' ? '$' . number_format($t['amount_usd'], 2) : 'Rp ' . number_format($t['amount_idr'], 0, ',', '.') ?></td>
              <td>
                <span class="badge <?= $t['payment_status'] === 'PAID' ? 'bg-green' : 'bg-yellow' ?>"><?= $t['payment_status'] ?></span>
                <?php if ($t['payment_status'] === 'UNPAID' && $t['checkout_url']): ?>
                  <br><a href="<?= htmlspecialchars($t['checkout_url']) ?>" style="font-size:12px;color:#ea580c;font-weight:700;">Bayar &rarr;</a>
                <?php endif; ?>
              </td>
              <td><span class="badge <?= $t['topup_status'] === 'SUCCESS' ? 'bg-green' : 'bg-yellow' ?>"><?= $t['topup_status'] ?></span></td>
              <td><?= $t['sn_token'] ? '<div class="sn-box">' . htmlspecialchars($t['sn_token']) . '</div>' : '<small style="color:#94a3b8;">Menunggu...</small>' ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
