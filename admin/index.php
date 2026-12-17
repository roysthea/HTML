<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
requireAdmin();

$total_users = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_products = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_trx = (int)$pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
$paid_trx = (int)$pdo->query("SELECT COUNT(*) FROM transactions WHERE payment_status = 'PAID'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - ROYSTHEA77</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <header>
    <a href="index.php">Admin ROYSTHEA77</a>
    <nav>
      <a href="index.php" class="active">Ringkasan</a>
      <a href="categories.php">Kategori</a>
      <a href="products.php">Produk</a>
      <a href="transactions.php">Transaksi &amp; Resi</a>
      <a href="../blog/manage.php">Blog / Info</a>
      <a href="../index.php" target="_blank">Toko &rarr;</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>
  <div class="container">
    <div class="stats-grid">
      <div class="stat-card"><span>Total Member</span><strong><?= $total_users ?></strong></div>
      <div class="stat-card"><span>Total Produk</span><strong><?= $total_products ?></strong></div>
      <div class="stat-card"><span>Total Order</span><strong><?= $total_trx ?></strong></div>
      <div class="stat-card"><span>Order Lunas (PAID)</span><strong><?= $paid_trx ?></strong></div>
    </div>
    <div class="card">
      <h3>Menu Cepat Pengelolaan Toko</h3>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="categories.php" class="btn">Kelola Kategori</a>
        <a href="products.php" class="btn">Kelola Produk Digital &amp; Fisik</a>
        <a href="transactions.php" class="btn">Cek Transaksi &amp; Input Resi</a>
        <a href="../blog/manage.php" class="btn">Kelola Blog &amp; Info Random</a>
      </div>
    </div>
  </div>
</body>
</html>
