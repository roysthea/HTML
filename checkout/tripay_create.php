<?php
function createTripayInvoice($product, $ref_id, $target, $payment) {
    $tripay_method = ($payment === 'TRIPAY_VA') ? 'BRIVA' : 'QRIS';
    $amount = (int)$product['price_idr'];
    $signature = hash_hmac('sha256', TRIPAY_MERCHANT_CODE . $ref_id . $amount, TRIPAY_PRIVATE_KEY);

    $payload = [
        'method'         => $tripay_method,
        'merchant_ref'   => $ref_id,
        'amount'         => $amount,
        'customer_name'  => $_SESSION['user_name'],
        'customer_email' => $_SESSION['user_email'],
        'order_items'    => [[
            'sku'      => $product['code'],
            'name'     => $product['name'] . ' (' . $target . ')',
            'price'    => $amount,
            'quantity' => 1
        ]],
        'return_url'     => BASE_URL . '/user/dashboard.php',
        'expired_time'   => time() + (24 * 3600),
        'signature'      => $signature
    ];

    $ch = curl_init(TRIPAY_BASE_URL . '/transaction/create');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . TRIPAY_API_KEY],
        CURLOPT_POSTFIELDS     => http_build_query($payload)
    ]);
    $res = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if (!empty($res['success'])) {
        return [
            'checkout_url' => $res['data']['checkout_url'],
            'gateway_ref'  => $res['data']['reference']
        ];
    }
    die("Gagal membuat tagihan Tripay: " . htmlspecialchars($res['message'] ?? 'Unknown Error'));
}
