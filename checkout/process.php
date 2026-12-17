<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/tripay_create.php';
require_once __DIR__ . '/paypal_create.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = BASE_URL . '/checkout/process.php?' . http_build_query($_GET);
    header('Location: ' . BASE_URL . '/user/login.php');
    exit;
}

$code    = $_GET['code'] ?? '';
$target  = trim($_GET['target'] ?? '');
$address = trim($_GET['address'] ?? '');
$payment = $_GET['payment'] ?? 'TRIPAY_QRIS';

$product = validateCheckoutInput($pdo, $code, $target, $address);
$is_physical = (int)$product['is_physical'];
$ref_id = 'TP77-' . date('YmdHis') . '-' . rand(100, 999);

if (strpos($payment, 'TRIPAY_') === 0) {
    $gw = createTripayInvoice($product, $ref_id, $target, $payment);
} elseif ($payment === 'PAYPAL_USD') {
    $gw = createPaypalOrder($product, $ref_id, $target);
} else {
    die("Metode pembayaran tidak dikenali.");
}

$stmt = $pdo->prepare("INSERT INTO transactions (ref_id, user_id, product_code, product_name, is_physical, target_number, shipping_address, payment_method, amount_idr, amount_usd, gateway_ref, checkout_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $ref_id,
    $_SESSION['user_id'],
    $product['code'],
    $product['name'],
    $is_physical,
    $target,
    $address ?: null,
    $payment,
    $product['price_idr'],
    $product['price_usd'],
    $gw['gateway_ref'],
    $gw['checkout_url']
]);

if ($is_physical === 1) {
    $pdo->prepare("UPDATE products SET stock = GREATEST(stock - 1, 0) WHERE code = ?")->execute([$product['code']]);
}

header('Location: ' . $gw['checkout_url']);
exit;
