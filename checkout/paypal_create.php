<?php
function createPaypalOrder($product, $ref_id, $target) {
    $ch = curl_init(PAYPAL_BASE_URL . '/v1/oauth2/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD        => PAYPAL_CLIENT_ID . ':' . PAYPAL_SECRET,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => 'grant_type=client_credentials'
    ]);
    $auth = json_decode(curl_exec($ch), true);
    curl_close($ch);

    $access_token = $auth['access_token'] ?? '';
    if (!$access_token) {
        die("Gagal koneksi ke PayPal API.");
    }

    $order_payload = [
        'intent' => 'CAPTURE',
        'purchase_units' => [[
            'reference_id' => $ref_id,
            'description'  => $product['name'] . ' - ' . $target,
            'amount'       => [
                'currency_code' => 'USD',
                'value'         => number_format($product['price_usd'], 2, '.', '')
            ]
        ]],
        'application_context' => [
            'return_url' => BASE_URL . '/checkout/paypal_return.php?ref_id=' . $ref_id,
            'cancel_url' => BASE_URL . '/checkout/cancel.php?ref_id=' . $ref_id
        ]
    ];

    $ch = curl_init(PAYPAL_BASE_URL . '/v2/checkout/orders');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $access_token
        ],
        CURLOPT_POSTFIELDS     => json_encode($order_payload)
    ]);
    $order_res = json_decode(curl_exec($ch), true);
    curl_close($ch);

    $gateway_ref = $order_res['id'] ?? '';
    $checkout_url = '';
    foreach ($order_res['links'] ?? [] as $link) {
        if ($link['rel'] === 'approve') {
            $checkout_url = $link['href'];
            break;
        }
    }
    if (!$checkout_url) {
        die("Gagal membuat sesi pembayaran PayPal.");
    }
    return ['checkout_url' => $checkout_url, 'gateway_ref' => $gateway_ref];
}
