<?php
function validateCheckoutInput($pdo, $code, $target, $address) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE code = ? AND status = 1 LIMIT 1");
    $stmt->execute([$code]);
    $product = $stmt->fetch();

    if (!$product || !$target) {
        die("Produk tidak ditemukan atau data tujuan kosong. <a href='../index.php'>Kembali</a>");
    }
    if ((int)$product['is_physical'] === 1 && !$address) {
        die("Produk fisik wajib menyertakan alamat pengiriman. <a href='../index.php'>Kembali</a>");
    }
    return $product;
}
