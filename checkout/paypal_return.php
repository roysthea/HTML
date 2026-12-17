<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/iak_service.php';

$ref_id = $_GET['ref_id'] ?? '';
$paypal_order_id = $_GET['token'] ?? '';

if (!$ref_id || !$paypal_order_id) {
    header('Location: ' . BASE_URL . '/user/dashboard.php');
    exit;
}

$ch = curl_init(PAYPAL_BASE_URL . '/v1/oauth2/token');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD        => PAYPAL_CLIENT_ID . ':' . PAYPAL_SECRET,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => 'grant_type=client_credentials'
]);
$auth = json_decode(curl_exec($ch), true);
curl_close($ch);

$ch = curl_init(PAYPAL_BASE_URL . "/v2/checkout/orders/{$paypal_order_id}/capture");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . ($auth['access_token'] ?? '')
    ]
]);
$capture = json_decode(curl_exec($ch), true);
curl_close($ch);

if (($capture['status'] ?? '') === 'COMPLETED') {
    $pdo->prepare("UPDATE transactions SET payment_status = 'PAID' WHERE ref_id = ?")->execute([$ref_id]);
    processIakTopup($pdo, $ref_id);
    header('Location: success.php?ref_id=' . urlencode($ref_id));
    exit;
}

header('Location: ' . BASE_URL . '/user/dashboard.php');
exit;
