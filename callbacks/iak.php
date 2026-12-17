<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/logger.php';

$json = file_get_contents('php://input');
logWebhook('iak', $json);

$payload = json_decode($json, true);
$data = $payload['data'] ?? [];

$ref_id = $data['ref_id'] ?? '';
$status = $data['status'] ?? '';
$sn     = $data['sn'] ?? '';

if ($ref_id) {
    if ($status == '1') {
        $pdo->prepare("UPDATE transactions SET topup_status = 'SUCCESS', sn_token = ? WHERE ref_id = ?")
            ->execute([$sn ?: 'Sukses', $ref_id]);
    } elseif ($status == '2') {
        $pdo->prepare("UPDATE transactions SET topup_status = 'FAILED', sn_token = ? WHERE ref_id = ?")
            ->execute([$data['message'] ?? 'Gagal', $ref_id]);
    }
}
echo json_encode(['status' => 'ok']);
