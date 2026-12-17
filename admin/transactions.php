<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
requireAdmin();

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'update_fulfillment') {
    $trx_id       = (int)($_POST['trx_id'] ?? 0);
    $topup_status = $_POST['topup_status'] ?? 'PROCESS';
    $sn_token     = trim($_POST['sn_token'] ?? '');
    if ($trx_id > 0 && in_array($topup_status, ['PENDING', 'PROCESS', 'SUCCESS', 'FAILED'])) {
        $pdo->prepare("UPDATE transactions SET topup_status = ?, sn_token = ? WHERE id = ?")
            ->execute([$topup_status, $sn_token, $trx_id]);
        $flash = "Status & Resi / SN transaksi berhasil diperbarui.";
    }
}

$recent_trx = $pdo->query("SELECT t.*, u.name AS user_name, u.email AS user_email FROM transactions t LEFT JOIN users u ON t.user_id = u.id ORDER BY t.id DESC LIMIT 50")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi &amp; Resi - ROYSTHEA77</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <header>
    <a href="index.php">Admin ROYSTHEA77</a>
    <nav>
      <a href="index.php">Ringkasan</a>
      <a href="categories.php">Kategori</a>
      <a href="products.php">Produk</a>
      <a href="transactions.php" class="active">Transaksi &amp; Resi</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>
  <div class="container">
    <?php if ($flash): ?><div class="flash"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <div class="card">
      <h3>Monitoring Transaksi &amp; Input Resi Produk Fisik</h3>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Ref ID &amp; Member</th><th>Produk &amp; Alamat</th><th>Nominal &amp; Bayar</th><th>Update Status &amp; Resi / SN</th></tr></thead>
          <tbody>
            <?php if (empty($recent_trx)): ?>
              <tr><td colspan="4" style="text-align:center;color:#64748b;">Belum ada transaksi.</td></tr>
            <?php else: ?>
              <?php foreach ($recent_trx as $t): ?>
              <tr>
                <td><b><?= htmlspecialchars($t['ref_id']) ?></b><br><small><?= htmlspecialchars($t['user_name'] ?? '-') ?></small><br><small><?= $t['created_at'] ?></small></td>
                <td>
                  <b><?= htmlspecialchars($t['product_name']) ?></b>
                  <span class="badge <?= $t['is_physical'] ? 'b-phys' : 'b-dig' ?>"><?= $t['is_physical'] ? 'Fisik' : 'Digital' ?></span><br>
                  <small>Tujuan: <b><?= htmlspecialchars($t['target_number']) ?></b></small>
                  <?php if (!empty($t['shipping_address'])): ?><br><small>Alamat: <?= htmlspecialchars($t['shipping_address']) ?></small><?php endif; ?>
                </td>
                <td>
                  <b><?= $t['payment_method'] === 'PAYPAL_USD' ? '$' . number_format($t['amount_usd'], 2) : 'Rp ' . number_format($t['amount_idr'], 0, ',', '.') ?></b><br>
                  <small><?= htmlspecialchars($t['payment_method']) ?> &bull; Bayar: <b><?= $t['payment_status'] ?></b></small>
                </td>
                <td>
                  <form method="POST" style="display:flex; flex-direction:column; gap:6px; min-width:220px;">
                    <input type="hidden" name="act" value="update_fulfillment">
                    <input type="hidden" name="trx_id" value="<?= $t['id'] ?>">
                    <div style="display:flex; gap:6px;">
                      <select name="topup_status" style="margin-bottom:0; padding:5px 8px; font-size:12px;">
                        <?php foreach (['PENDING','PROCESS','SUCCESS','FAILED'] as $st): ?>
                          <option value="<?= $st ?>" <?= $t['topup_status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                      </select>
                      <input type="text" name="sn_token" value="<?= htmlspecialchars($t['sn_token'] ?? '') ?>" placeholder="No. Resi / SN" style="margin-bottom:0; padding:5px 8px; font-size:12px;">
                    </div>
                    <button type="submit" class="btn btn-sm">Simpan</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
