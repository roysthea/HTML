<?php
require_once __DIR__ . '/config.php';
$stmtCat = $pdo->query("SELECT slug, name, is_physical FROM categories WHERE status = 1 ORDER BY sort_order ASC, id ASC");
$categories = $stmtCat->fetchAll();
$stmt = $pdo->query("SELECT code, category, name, is_physical, weight_gram, stock, price_idr, price_usd FROM products WHERE status = 1 ORDER BY price_idr ASC");
$products = $stmt->fetchAll();
$recent_orders = [];
if (isset($_SESSION['user_id'])) {
$stmtTrx = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC LIMIT 5");
$stmtTrx->execute([$_SESSION['user_id']]);
$recent_orders = $stmtTrx->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>ROYSTHEA77 - Produk Digital &amp; Produk Fisik Otomatis</title>
<link rel="stylesheet" href="assets/style.css"/>
<link rel="stylesheet" href="blog/blog.css"/>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main class="mp-container">
<div class="mp-banner">
<div class="mp-banner-brand">
<svg width="34" height="34" viewBox="0 0 24 24" fill="#ffffff"><path d="M11 21h-1l1-7H7.5c-.58 0-.57-.32-.38-.66.19-.34.05-.08.07-.12C8.48 10.94 10.42 7.54 13 3h1l-1 7h3.5c.49 0 .56.33.47.51l-.07.15C12.96 17.55 11 21 11 21z"/></svg>
<div>
<h1>ROYSTHEA<span>77</span></h1>
<div class="mp-tagline">Menembus Malam, Menjemput Siang</div>
</div>
</div>
<p>Pulsa, Paket Data, E-Wallet, Token PLN, Voucher Game &amp; Produk Fisik. Pembayaran QRIS, Virtual Account (IDR) &amp; PayPal (USD).</p>
</div>
<?php if (!isset($_SESSION['user_id'])): ?>
<div class="mp-member-bar">
<span><strong>Wajib Login Member:</strong> Silakan masuk dengan Google atau Email untuk bertransaksi, mengisi alamat kirim produk fisik, dan mengecek SN / Token / Resi.</span>
<a href="user/login.php">Login Sekarang &rarr;</a>
</div>
<?php endif; ?>
<div class="mp-alert" id="globalAlert"></div>
<div class="mp-main">
<div>
<div class="mp-box">
<div class="mp-step"><span class="mp-num">1</span> Masukkan Data Tujuan / Penerima</div>
<input class="mp-input" id="custTarget" placeholder="Nomor HP / ID Tujuan / Nama Penerima Barang" type="text"/>
<div id="physicalAddressBox" style="display:none;">
<textarea class="mp-textarea" id="shippingAddress" rows="3" placeholder="Alamat Lengkap Pengiriman Barang (Jalan, No. Rumah, Kelurahan, Kecamatan, Kota, Kode Pos)"></textarea>
</div>
<div class="mp-hint" id="targetHint">Untuk produk digital: masukkan nomor HP, E-Wallet, ID PLN, atau ID Game. Untuk produk fisik: masukkan nama/no. HP penerima &amp; alamat lengkap.</div>
</div>
<div class="mp-box">
<div class="mp-step"><span class="mp-num">2</span> Pilih Kategori &amp; Produk</div>
<div class="mp-tabs" id="categoryTabs">
<button class="mp-tab active" data-slug="all" onclick="filterCat('all', this)" type="button">Semua</button>
<?php foreach ($categories as $cat): ?>
<button class="mp-tab" data-slug="<?= htmlspecialchars($cat['slug']) ?>" onclick="filterCat('<?= htmlspecialchars($cat['slug']) ?>', this)" type="button">
<?= htmlspecialchars($cat['name']) ?> <?= $cat['is_physical'] ? '(Fisik)' : '' ?>
</button>
<?php endforeach; ?>
</div>
<div class="mp-prod-grid" id="productContainer"></div>
</div>
<div class="mp-box">
<div class="mp-step"><span class="mp-num">3</span> Pilih Metode Pembayaran</div>
<div class="mp-pay-list" id="paymentContainer">
<div class="mp-pay-item selected" onclick="selectPay('TRIPAY_QRIS', this)">
<div>
<div class="mp-pay-title">QRIS (Semua E-Wallet &amp; Mobile Banking)</div>
<div class="mp-pay-sub">DANA, OVO, GoPay, ShopeePay, BCA, BRI, Mandiri</div>
</div>
<span class="mp-pay-tag tag-idr">IDR Tripay</span>
</div>
<div class="mp-pay-item" onclick="selectPay('TRIPAY_VA', this)">
<div>
<div class="mp-pay-title">Virtual Account Bank (BRI / BCA / Mandiri)</div>
<div class="mp-pay-sub">Verifikasi otomatis tanpa perlu konfirmasi manual</div>
</div>
<span class="mp-pay-tag tag-idr">IDR Tripay</span>
</div>
<div class="mp-pay-item" onclick="selectPay('PAYPAL_USD', this)">
<div>
<div class="mp-pay-title">PayPal Checkout (USD)</div>
<div class="mp-pay-sub">Pembayaran instan menggunakan saldo PayPal / Kartu</div>
</div>
<span class="mp-pay-tag tag-usd">USD PayPal</span>
</div>
</div>
<button class="mp-btn" id="btnSubmit" onclick="submitOrder()" type="button">Beli Sekarang</button>
</div>
</div>
<div>
<div class="mp-box">
<div class="mp-step">Ringkasan Pesanan</div>
<div style="font-size:14px; line-height:1.9; color:#475569;">
<div style="display:flex; justify-content:space-between; gap:8px;">
<span>Produk:</span>
<strong id="sumProd" style="color:#0f172a; text-align:right;">-</strong>
</div>
<div style="display:flex; justify-content:space-between; gap:8px;">
<span>Tipe:</span>
<strong id="sumType" style="color:#0f172a; text-align:right;">Digital</strong>
</div>
<div style="display:flex; justify-content:space-between; gap:8px;">
<span>Tujuan:</span>
<strong id="sumTarget" style="color:#0f172a; text-align:right;">-</strong>
</div>
<div style="display:flex; justify-content:space-between; gap:8px;">
<span>Metode Bayar:</span>
<strong id="sumPay" style="color:#0f172a; text-align:right;">QRIS (IDR)</strong>
</div>
<hr style="border:none; border-top:1px solid #e2e8f0; margin:10px 0;"/>
<div style="display:flex; justify-content:space-between; align-items:center;">
<span>Total Bayar:</span>
<strong id="sumTotal" style="color:#ea580c; font-size:18px;">Rp 0</strong>
</div>
</div>
</div>

<div class="mp-box">
<div class="mp-step" style="justify-content:space-between;">
<span>Riwayat &amp; Cek SN / Token / Resi</span>
<a class="mp-btn mp-btn-sm mp-btn-outline" href="user/dashboard.php">Semua Riwayat</a>
</div>

<?php if (!isset($_SESSION['user_id'])): ?>
<p style="font-size:13px; color:#475569; line-height:1.6; margin-bottom:12px;">
Login ke akun Member Anda untuk melihat riwayat transaksi, menyalin Nomor SN / Token PLN, atau melacak Nomor Resi produk fisik.
</p>
<a class="mp-btn" href="user/login.php" style="margin-top:0;">Login untuk Cek Riwayat</a>
<?php elseif (empty($recent_orders)): ?>
<p style="font-size:13px; color:#64748b;">Belum ada riwayat transaksi pada akun Anda.</p>
<?php else: ?>
<?php foreach ($recent_orders as $o): ?>
<div class="mp-hist-item">
<div style="display:flex; justify-content:space-between; font-weight:700;">
<span><?= htmlspecialchars($o['product_name']) ?></span>
<span style="color:#ea580c;">
<?= $o['payment_method'] === 'PAYPAL_USD' ? '$' . number_format($o['amount_usd'], 2) : 'Rp ' . number_format($o['amount_idr'], 0, ',', '.') ?>
</span>
</div>
<div style="font-size:11px; color:#64748b; margin:4px 0;">
<?= htmlspecialchars($o['ref_id']) ?> &bull; <?= htmlspecialchars($o['target_number']) ?>
</div>
<div>
<span class="mp-badge <?= $o['payment_status'] === 'PAID' ? 'b-paid' : 'b-wait' ?>">Bayar: <?= $o['payment_status'] ?></span>
<span class="mp-badge <?= $o['topup_status'] === 'SUCCESS' ? 'b-ok' : ($o['topup_status'] === 'FAILED' ? 'b-fail' : 'b-wait') ?>">
<?= $o['is_physical'] ? 'Pengiriman: ' . $o['topup_status'] : 'Top-Up: ' . $o['topup_status'] ?>
</span>
</div>
<?php if (!empty($o['sn_token'])): ?>
<div class="mp-sn"><?= $o['is_physical'] ? 'No. Resi: ' : 'SN / Token: ' ?><?= htmlspecialchars($o['sn_token']) ?></div>
<?php elseif ($o['payment_status'] === 'UNPAID' && !empty($o['checkout_url'])): ?>
<div style="margin-top:6px;"><a href="<?= htmlspecialchars($o['checkout_url']) ?>" style="color:#ea580c; font-weight:700; font-size:12px;">Lanjutkan Pembayaran &rarr;</a></div>
<?php endif; ?>
</div>
<?php endforeach; ?>
<a class="mp-btn mp-btn-outline" href="user/dashboard.php" style="margin-top:4px;">Lihat Selengkapnya di Dashboard</a>
<?php endif; ?>
</div>
</div>
</div>
<?php include __DIR__ . '/blog/widget_home.php'; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
const CATEGORIES = <?= json_encode($categories, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const CATALOG = <?= json_encode($products, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
let currentCategory = 'all';
let searchKeyword = '';
let selectedProduct = CATALOG[0] || null;
let selectedPayment = 'TRIPAY_QRIS';
</script>
<script src="assets/app.js"></script>
</body>
</html>
