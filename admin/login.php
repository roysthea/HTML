<?php
require_once __DIR__ . '/../config.php';

if (!empty($_SESSION['is_admin'])) {
    header('Location: index.php');
    exit;
}

$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if ($u === ADMIN_USERNAME && $p === ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
        header('Location: index.php');
        exit;
    } else {
        $login_error = 'Username atau password admin salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - ROYSTHEA77</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #fff7ed; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 16px; }
    .box { background: #fff; padding: 28px; border-radius: 14px; width: 100%; max-width: 380px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #fed7aa; }
    h2 { color: #ea580c; margin: 0 0 16px; text-align: center; }
    input { width: 100%; padding: 11px; margin-bottom: 12px; border: 1.5px solid #cbd5e1; border-radius: 10px; box-sizing: border-box; font-size: 14px; }
    button { width: 100%; padding: 12px; background: #ea580c; color: #fff; border: none; border-radius: 10px; font-weight: 700; font-size: 15px; cursor: pointer; }
    .err { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 12px; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Admin ROYSTHEA77</h2>
    <?php if ($login_error): ?><div class="err"><?= htmlspecialchars($login_error) ?></div><?php endif; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Username Admin" required>
      <input type="password" name="password" placeholder="Password Admin" required>
      <button type="submit">Masuk Panel Admin</button>
    </form>
  </div>
</body>
</html>
