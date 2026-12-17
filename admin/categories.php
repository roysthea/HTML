<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
requireAdmin();

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    if ($act === 'save_category') {
        $cat_id      = (int)($_POST['cat_id'] ?? 0);
        $slug        = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($_POST['slug'] ?? '')));
        $name        = trim($_POST['name'] ?? '');
        $is_physical = isset($_POST['is_physical']) ? 1 : 0;
        $sort        = (int)($_POST['sort_order'] ?? 0);
        $status      = isset($_POST['status']) ? 1 : 0;

        if ($slug && $name) {
            if ($cat_id > 0) {
                $pdo->prepare("UPDATE categories SET slug = ?, name = ?, is_physical = ?, sort_order = ?, status = ? WHERE id = ?")
                    ->execute([$slug, $name, $is_physical, $sort, $status, $cat_id]);
                $flash = "Kategori '$name' diperbarui.";
            } else {
                $pdo->prepare("INSERT INTO categories (slug, name, is_physical, sort_order, status) VALUES (?, ?, ?, ?, ?)")
                    ->execute([$slug, $name, $is_physical, $sort, $status]);
                $flash = "Kategori '$name' ditambahkan.";
            }
        }
    } elseif ($act === 'delete_category') {
        $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([(int)($_POST['cat_id'] ?? 0)]);
        $flash = "Kategori dihapus.";
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY sort_order ASC, id ASC")->fetchAll();
$edit_cat = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $s->execute([(int)$_GET['edit']]);
    $edit_cat = $s->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Kategori - ROYSTHEA77</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <header>
    <a href="index.php">Admin ROYSTHEA77</a>
    <nav>
      <a href="index.php">Ringkasan</a>
      <a href="categories.php" class="active">Kategori</a>
      <a href="products.php">Produk</a>
      <a href="transactions.php">Transaksi &amp; Resi</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>
  <div class="container">
    <?php if ($flash): ?><div class="flash"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <div class="grid-2">
      <div class="card">
        <h3><?= $edit_cat ? 'Edit Kategori' : 'Tambah Kategori Baru' ?></h3>
        <form method="POST">
          <input type="hidden" name="act" value="save_category">
          <input type="hidden" name="cat_id" value="<?= $edit_cat['id'] ?? 0 ?>">
          <label>Nama Kategori</label>
          <input type="text" name="name" value="<?= htmlspecialchars($edit_cat['name'] ?? '') ?>" required>
          <div class="row-2">
            <div><label>Slug</label><input type="text" name="slug" value="<?= htmlspecialchars($edit_cat['slug'] ?? '') ?>" required></div>
            <div><label>Urutan</label><input type="number" name="sort_order" value="<?= htmlspecialchars($edit_cat['sort_order'] ?? 0) ?>"></div>
          </div>
          <label><input type="checkbox" name="is_physical" <?= (!empty($edit_cat) && $edit_cat['is_physical']) ? 'checked' : '' ?>> Produk Fisik (Wajib Alamat)</label>
          <label style="margin-bottom:12px;"><input type="checkbox" name="status" <?= (!isset($edit_cat) || $edit_cat['status']) ? 'checked' : '' ?>> Aktif</label>
          <button type="submit" class="btn"><?= $edit_cat ? 'Simpan' : '+ Tambah Kategori' ?></button>
          <?php if ($edit_cat): ?><a href="categories.php" class="btn btn-cancel">Batal</a><?php endif; ?>
        </form>
      </div>
      <div class="card">
        <h3>Daftar Kategori</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Urutan</th><th>Nama</th><th>Tipe</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($categories as $c): ?>
              <tr>
                <td><?= (int)$c['sort_order'] ?></td>
                <td><b><?= htmlspecialchars($c['name']) ?></b><br><small><code><?= htmlspecialchars($c['slug']) ?></code></small></td>
                <td><span class="badge <?= $c['is_physical'] ? 'b-phys' : 'b-dig' ?>"><?= $c['is_physical'] ? 'Fisik' : 'Digital' ?></span></td>
                <td><span class="badge <?= $c['status'] ? 'b-on' : 'b-off' ?>"><?= $c['status'] ? 'Aktif' : 'Off' ?></span></td>
                <td>
                  <a href="categories.php?edit=<?= $c['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus kategori?');">
                    <input type="hidden" name="act" value="delete_category">
                    <input type="hidden" name="cat_id" value="<?= $c['id'] ?>">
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
