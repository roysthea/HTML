<?php
require_once __DIR__ . '/../config.php';

if (!isset($_GET['code'])) {
    header('Location: login.php');
    exit;
}

$ch = curl_init('https://oauth2.googleapis.com/token');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        'code'          => $_GET['code'],
        'client_id'     => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri'  => GOOGLE_REDIRECT_URI,
        'grant_type'    => 'authorization_code'
    ])
]);
$token_res = json_decode(curl_exec($ch), true);
curl_close($ch);

if (!isset($token_res['access_token'])) {
    die('Gagal autentikasi Google OAuth.');
}

$ch = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $token_res['access_token']]
]);
$google_user = json_decode(curl_exec($ch), true);
curl_close($ch);

$google_id = $google_user['id'];
$email     = $google_user['email'];
$name      = $google_user['name'] ?? explode('@', $email)[0];

$stmt = $pdo->prepare("SELECT * FROM users WHERE google_id = ? OR email = ? LIMIT 1");
$stmt->execute([$google_id, $email]);
$user = $stmt->fetch();

if ($user) {
    if (!$user['google_id']) {
        $pdo->prepare("UPDATE users SET google_id = ? WHERE id = ?")->execute([$google_id, $user['id']]);
    }
    $user_id = $user['id'];
} else {
    $stmt = $pdo->prepare("INSERT INTO users (google_id, name, email) VALUES (?, ?, ?)");
    $stmt->execute([$google_id, $name, $email]);
    $user_id = $pdo->lastInsertId();
}

$_SESSION['user_id']    = $user_id;
$_SESSION['user_name']  = $name;
$_SESSION['user_email'] = $email;

$redirect = $_SESSION['redirect_after_login'] ?? 'dashboard.php';
unset($_SESSION['redirect_after_login']);
header('Location: ' . $redirect);
exit;
