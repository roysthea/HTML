<?php
session_start();

// 1. Konfigurasi Database MySQL ByetHost
define('DB_HOST', 'sqlXXX.byethost4.com');
define('DB_USER', 'b4_XXXXXXXX');
define('DB_PASS', 'PASSWORD_DB_ANDA');
define('DB_NAME', 'b4_XXXXXXXX_tp77');

define('BASE_URL', 'https://tp77.byethost4.com');

// 2. Kredensial Admin Panel (Akses melalui /admin/)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'TokoPulsa77#2026');

// 3. Google OAuth 2.0
define('GOOGLE_CLIENT_ID', 'ISI_GOOGLE_CLIENT_ID_ANDA.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', 'ISI_GOOGLE_CLIENT_SECRET_ANDA');
define('GOOGLE_REDIRECT_URI', BASE_URL . '/user/google_callback.php');

// 4. IAK Prepaid API
define('IAK_USERNAME', '0812XXXXXXXX');
define('IAK_API_KEY', 'ISI_IAK_API_KEY_ANDA');
define('IAK_MODE', 'sandbox');
define('IAK_BASE_URL', IAK_MODE === 'production' ? 'https://prepaid.iak.id' : 'https://prepaid.iak.dev');

// 5. Tripay Payment Gateway (IDR)
define('TRIPAY_API_KEY', 'ISI_TRIPAY_API_KEY');
define('TRIPAY_PRIVATE_KEY', 'ISI_TRIPAY_PRIVATE_KEY');
define('TRIPAY_MERCHANT_CODE', 'ISI_MERCHANT_CODE');
define('TRIPAY_MODE', 'sandbox');
define('TRIPAY_BASE_URL', TRIPAY_MODE === 'production' ? 'https://tripay.co.id/api' : 'https://tripay.co.id/api-sandbox');

// 6. PayPal REST API (USD)
define('PAYPAL_CLIENT_ID', 'ISI_PAYPAL_CLIENT_ID');
define('PAYPAL_SECRET', 'ISI_PAYPAL_SECRET');
define('PAYPAL_MODE', 'sandbox');
define('PAYPAL_BASE_URL', PAYPAL_MODE === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com');

try {
$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
} catch (PDOException $e) {
die("Koneksi database gagal. Periksa pengaturan di config.php: " . htmlspecialchars($e->getMessage()));
}
?>
