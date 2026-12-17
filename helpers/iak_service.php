<?php
function processIakTopup($pdo, $ref_id) {
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE ref_id = ? LIMIT 1");
    $stmt->execute([$ref_id]);
    $trx = $stmt->fetch();

    if (!$trx || $trx['payment_status'] !== 'PAID' || $trx['topup_status'] === 'SUCCESS') {
        return false;
    }

    if ((int)$trx['is_physical'] === 1) {
        $pdo->prepare("UPDATE transactions SET topup_status = 'PROCESS' WHERE ref_id = ?")->execute([$ref_id]);
        return ['physical' => true];
    }

    $pdo->prepare("UPDATE transactions SET topup_status = 'PROCESS' WHERE ref_id = ?")->execute([$ref_id]);

    $sign = md5(IAK_USERNAME . IAK_API_KEY . $ref_id);
    $payload = [
        'username'     => IAK_USERNAME,
        'customer_id'  => $trx['target_number'],
        'product_code' => $trx['product_code'],
        'ref_id'       => $ref_id,
        'sign'         => $sign
    ];

    $ch = curl_init(IAK_BASE_URL . '/api/top-up');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_TIMEOUT        => 30
    ]);
    $response = curl_exec($ch);
    curl_close($ch);

    $res = json_decode($response, true);
    $data = $res['data'] ?? [];
    $status_code = $data['status'] ?? 0;
    $sn = $data['sn'] ?? null;

    if ($status_code == 1) {
        $pdo->prepare("UPDATE transactions SET topup_status = 'SUCCESS', sn_token = ? WHERE ref_id = ?")
            ->execute([$sn ?: 'Transaksi Sukses', $ref_id]);
    } elseif ($status_code == 2) {
        $pdo->prepare("UPDATE transactions SET topup_status = 'FAILED', sn_token = ? WHERE ref_id = ?")
            ->execute([$data['message'] ?? 'Gagal dari provider', $ref_id]);
    }
    return $res;
}
