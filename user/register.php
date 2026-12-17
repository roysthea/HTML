<?php
require_once __DIR__ . '/../config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || strlen($password) < 6) {
        $error = 'Isi nama, email valid, dan password minimal 6 karakter.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone ?: null, $hash]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Email sudah terdaftar. Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Member - ROYSTHEA77</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #fff7ed; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 16px; }
    .box { background: #fff; padding: 28px; border-radius: 14px; width: 100%; max-width: 400px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #fed7aa; }
    h2 { color: #ea580c; margin: 0 0 16px; text-align: center; }
    input { width: 100%; padding: 11px; margin-bottom: 12px; border: 1.5px solid #cbd5e1; border-radius: 10px; box-sizing: border-box; font-size: 0.95rem; }
    .btn-primary { width: 100%; padding: 12px; background: #ea580c; color: #fff; border: none; border-radius: 10px; font-weight: 700; font-size: 1rem; cursor: pointer; }
    .err { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; font-size: 0.88rem; margin-bottom: 14px; }
    .links { display: flex; justify-content: space-between; margin-top: 16px; font-size: 0.88rem; }
    .links a { color: #ea580c; text-decoration: none; font-weight: 600; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Daftar Member Baru</h2>
    <?php if ($error): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
      <input type="text" name="name" placeholder="Nama Lengkap" required>
      <input type="email" name="email" placeholder="Alamat Email" required>
      <input type="text" name="phone" placeholder="Nomor WhatsApp / HP (opsional)">
      <input type="password" name="password" placeholder="Password (min. 6 karakter)" required>
      <button type="submit" class="btn-primary">Daftar Sekarang</button>
    </form>
    <div class="links">
      <a href="../index.php">&larr; Beranda</a>
      <a href="login.php">Sudah Punya Akun &rarr;</a>
    </div>
  </div>
</body>
</html>
