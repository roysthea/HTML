<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
requireAdmin();

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    if ($act === 'save_product') {
        $prod_id     = (int)($_POST['prod_id'] ?? 0);
        $code        = trim($_POST['code'] ?? '');
        $category    = trim($_POST['category'] ?? '');
        $name        = trim($_POST['name'] ?? '');
        $is_physical = isset($_POST['is_physical']) ? 1 : 0;
        $weight_gram = (int)($_POST['weight_gram'] ?? 0);
        $stock       = (int)($_POST['stock'] ?? 999);
        $price_idr   = (float)($_POST['price_idr'] ?? 0);
        $price_usd   = (float)($_POST['price_usd'] ?? 0);
        $status      = isset($_POST['status']) ? 1 : 0;

        if ($code && $category && $name && $price_idr > 0) {
            if ($prod_id > 0) {
                $pdo->prepare("UPDATE products SET code = ?, category = ?, name = ?, is_physical = ?, weight_gram = ?, stock = ?, price_idr = ?, price_usd = ?, status = ? WHERE id = ?")
                    ->execute([$code, $category, $name, $is_physical, $weight_gram, $stock, $price_idr, $price_usd, $status, $prod_id]);
                $flash = "Produk '$name' diperbarui.";
            } else {
                $pdo->prepare("INSERT INTO products (code, category, name, is_physical, weight_gram, stock, price_idr, price_usd, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$code, $category, $name, $is_physical, $weight_gram, $stock, $price_idr, $price_usd, $status]);
                $flash = "Produk '$name' ditambahkan.";
            }
        }
    } elseif ($act === 'delete_product') {
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([(int)($_POST['prod_id'] ?? 0)]);
        $flash = "Produk dihapus.";
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY sort_order ASC, id ASC")->fetchAll();
$products   = $pdo->query("SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON p.category = c.slug ORDER BY p.is_physical DESC, p.category ASC, p.price_idr ASC")->fetchAll();
$edit_prod = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $s->execute([(int)$_GET['edit']]);
    $edit_prod = $s->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Produk - ROYSTHEA77</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <header>
    <a href="index.php">Admin ROYSTHEA77</a>
    <nav>
      <a href="index.php">Ringkasan</a>
      <a href="categories.php">Kategori</a>
      <a href="products.php" class="active">Produk</a>
      <a href="transactions.php">Transaksi &amp; Resi</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>
  <div class="container">
    <?php if ($flash): ?><div class="flash"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <div class="grid-2">
      <div class="card">
        <h3><?= $edit_prod ? 'Edit Produk' : 'Tambah Produk Baru' ?></h3>
        <form method="POST">
          <input type="hidden" name="act" value="save_product">
          <input type="hidden" name="prod_id" value="<?= $edit_prod['id'] ?? 0 ?>">
          <label>Kategori</label>
          <select name="category" required>
            <?php foreach ($categories as $c): ?>
              <option value="<?= htmlspecialchars($c['slug']) ?>" <?= (($edit_prod['category'] ?? '') === $c['slug']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <label>Kode Produk / SKU</label>
          <input type="text" name="code" value="<?= htmlspecialchars($edit_prod['code'] ?? '') ?>" required>
          <label>Nama Produk</label>
          <input type="text" name="name" value="<?= htmlspecialchars($edit_prod['name'] ?? '') ?>" required>
          <div class="row-3">
            <div><label>Harga IDR</label><input type="number" step="1" name="price_idr" value="<?= htmlspecialchars($edit_prod['price_idr'] ?? '') ?>" required></div>
            <div><label>Harga USD</label><input type="number" step="0.01" name="price_usd" value="<?= htmlspecialchars($edit_prod['price_usd'] ?? '') ?>" required></div>
            <div><label>Stok</label><input type="number" name="stock" value="<?= htmlspecialchars($edit_prod['stock'] ?? 50) ?>"></div>
          </div>
          <div class="row-2">
            <div><label>Berat (gram)</label><input type="number" name="weight_gram" value="<?= htmlspecialchars($edit_prod['weight_gram'] ?? 0) ?>"></div>
            <div style="padding-top:22px;"><label><input type="checkbox" name="is_physical" <?= (!empty($edit_prod) && $edit_prod['is_physical']) ? 'checked' : '' ?>> Produk Fisik</label></div>
          </div>
          <label style="margin-bottom:12px;"><input type="checkbox" name="status" <?= (!isset($edit_prod) || $edit_prod['status']) ? 'checked' : '' ?>> Aktif</label>
          <button type="submit" class="btn"><?= $edit_prod ? 'Simpan' : '+ Tambah Produk' ?></button>
          <?php if ($edit_prod): ?><a href="products.php" class="btn btn-cancel">Batal</a><?php endif; ?>
        </form>
      </div>
      <div class="card">
        <h3>Daftar Produk (<?= count($products) ?>)</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($products as $p): ?>
              <tr>
                <td><b><?= htmlspecialchars($p['name']) ?></b><br><small><code><?= htmlspecialchars($p['code']) ?></code></small></td>
                <td><?= htmlspecialchars($p['cat_name'] ?: $p['category']) ?></td>
                <td>Rp <?= number_format($p['price_idr'], 0, ',', '.') ?><br><small>$<?= number_format($p['price_usd'], 2) ?></small></td>
                <td><?= (int)$p['stock'] ?></td>
                <td>
                  <a href="products.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus produk?');">
                    <input type="hidden" name="act" value="delete_product">
                    <input type="hidden" name="prod_id" value="<?= $p['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-del">Hapus</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
