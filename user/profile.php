<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
requireUser();

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if ($name) {
        $pdo->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?")
            ->execute([$name, $phone ?: null, $address ?: null, $_SESSION['user_id']]);
        $_SESSION['user_name'] = $name;
        $flash = 'Profil & alamat pengiriman berhasil disimpan.';
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$u = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Member - ROYSTHEA77</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #fff7ed; margin: 0; padding: 20px; color: #0f172a; }
    .box { max-width: 480px; margin: 20px auto; background: #fff; padding: 24px; border-radius: 14px; border: 1px solid #fed7aa; }
    h2 { color: #ea580c; margin-top: 0; }
    label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #475569; }
    input, textarea { width: 100%; padding: 10px; border: 1.5px solid #cbd5e1; border-radius: 10px; margin-bottom: 14px; box-sizing: border-box; font-family: inherit; }
    button { width: 100%; padding: 12px; background: #ea580c; color: #fff; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; }
    .flash { background: #dcfce7; color: #15803d; padding: 10px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Profil &amp; Alamat Utama</h2>
    <?php if ($flash): ?><div class="flash"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <form method="POST">
      <label>Nama Lengkap</label>
      <input type="text" name="name" value="<?= htmlspecialchars($u['name'] ?? '') ?>" required>
      <label>Email</label>
      <input type="text" value="<?= htmlspecialchars($u['email'] ?? '') ?>" disabled>
      <label>Nomor HP / WhatsApp</label>
      <input type="text" name="phone" value="<?= htmlspecialchars($u['phone'] ?? '') ?>">
      <label>Alamat Pengiriman Default (Produk Fisik)</label>
      <textarea name="address" rows="3"><?= htmlspecialchars($u['address'] ?? '') ?></textarea>
      <button type="submit">Simpan Profil</button>
    </form>
    <p style="text-align:center; margin-top:16px;"><a href="dashboard.php" style="color:#ea580c; font-weight:600; text-decoration:none;">&larr; Kembali ke Dashboard</a></p>
  </div>
</body>
</html>
