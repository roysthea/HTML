<?php
require_once __DIR__ . '/../config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && $user['password'] && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $dest = $_SESSION['redirect_after_login'] ?? 'dashboard.php';
        unset($_SESSION['redirect_after_login']);
        header('Location: ' . $dest);
        exit;
    } else {
        $error = 'Email atau password salah.';
    }
}

$google_auth_url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
    'client_id'     => GOOGLE_CLIENT_ID,
    'redirect_uri'  => GOOGLE_REDIRECT_URI,
    'response_type' => 'code',
    'scope'         => 'email profile',
    'access_type'   => 'online'
]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Member - ROYSTHEA77</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #fff7ed; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 16px; }
    .box { background: #fff; padding: 28px; border-radius: 14px; width: 100%; max-width: 400px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #fed7aa; }
    h2 { color: #ea580c; margin: 0 0 6px; text-align: center; }
    p.sub { color: #64748b; font-size: 0.9rem; text-align: center; margin-bottom: 20px; }
    .btn-google { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 11px; border: 1.5px solid #cbd5e1; border-radius: 10px; text-decoration: none; color: #0f172a; font-weight: 600; background: #fff; box-sizing: border-box; }
    .divider { text-align: center; margin: 18px 0; color: #94a3b8; font-size: 0.85rem; }
    input { width: 100%; padding: 11px; margin-bottom: 12px; border: 1.5px solid #cbd5e1; border-radius: 10px; box-sizing: border-box; font-size: 0.95rem; }
    .btn-primary { width: 100%; padding: 12px; background: #ea580c; color: #fff; border: none; border-radius: 10px; font-weight: 700; font-size: 1rem; cursor: pointer; }
    .err { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; font-size: 0.88rem; margin-bottom: 14px; }
    .links { display: flex; justify-content: space-between; margin-top: 16px; font-size: 0.88rem; }
    .links a { color: #ea580c; text-decoration: none; font-weight: 600; }
  </style>
</head>
<body>
  <div class="box">
    <h2>ROYSTHEA77</h2>
    <p class="sub">Masuk untuk bertransaksi &amp; cek SN / Token / Resi</p>
    <?php if ($error): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <a href="<?= htmlspecialchars($google_auth_url) ?>" class="btn-google"><svg height="18" viewBox="0 0 24 24" width="18">
        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
      </svg> Lanjutkan dengan Google</a>
    <div class="divider">atau masuk dengan email</div>
    <form method="POST">
      <input type="email" name="email" placeholder="Alamat Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn-primary">Masuk Akun</button>
    </form>
    <div class="links">
      <a href="../index.php">&larr; Beranda</a>
      <a href="register.php">Daftar Akun Baru &rarr;</a>
    </div>
  </div>
</body>
</html>
