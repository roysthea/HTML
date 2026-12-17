<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/iak_service.php';
require_once __DIR__ . '/logger.php';

$json = file_get_contents('php://input');
logWebhook('paypal', $json);

$event = json_decode($json, true);
$type = $event['event_type'] ?? '';
$ref_id = $event['resource']['purchase_units'][0]['reference_id'] ?? '';

if ($type === 'PAYMENT.CAPTURE.COMPLETED' && $ref_id) {
    $pdo->prepare("UPDATE transactions SET payment_status = 'PAID' WHERE ref_id = ?")->execute([$ref_id]);
    processIakTopup($pdo, $ref_id);
}

http_response_code(200);
echo json_encode(['received' => true]);
