<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/iak_service.php';
require_once __DIR__ . '/logger.php';

$json = file_get_contents('php://input');
logWebhook('tripay', $json);

$callbackSignature = $_SERVER['HTTP_X_CALLBACK_SIGNATURE'] ?? '';
$signature = hash_hmac('sha256', $json, TRIPAY_PRIVATE_KEY);

if ($callbackSignature !== $signature) {
    http_response_code(403);
    exit('Invalid signature');
}

$data = json_decode($json, true);
$ref_id = $data['merchant_ref'] ?? '';
$status = $data['status'] ?? '';

if ($status === 'PAID') {
    $pdo->prepare("UPDATE transactions SET payment_status = 'PAID' WHERE ref_id = ?")->execute([$ref_id]);
    processIakTopup($pdo, $ref_id);
} elseif (in_array($status, ['EXPIRED', 'FAILED'])) {
    $pdo->prepare("UPDATE transactions SET payment_status = ? WHERE ref_id = ?")->execute([$status, $ref_id]);
}

echo json_encode(['success' => true]);
