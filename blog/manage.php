<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../admin/auth.php';
require_once __DIR__ . '/model.php';
requireAdmin();

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    if ($act === 'save_post') {
        $id      = (int)($_POST['id'] ?? 0);
        $label   = trim($_POST['category_label'] ?? 'Info');
        $title   = trim($_POST['title'] ?? '');
        $slug    = makeBlogSlug($_POST['slug'] ?: $title);
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $status  = isset($_POST['status']) ? 1 : 0;

        if ($title && $content) {
            if (!$excerpt) {
                $excerpt = mb_substr(strip_tags($content), 0, 140) . '...';
            }
            if ($id > 0) {
                $pdo->prepare("UPDATE blog_posts SET slug = ?, category_label = ?, title = ?, excerpt = ?, content = ?, status = ? WHERE id = ?")
                    ->execute([$slug, $label, $title, $excerpt, $content, $status, $id]);
                $flash = "Postingan '$title' berhasil diperbarui.";
            } else {
                $pdo->prepare("INSERT INTO blog_posts (slug, category_label, title, excerpt, content, status) VALUES (?, ?, ?, ?, ?, ?)")
                    ->execute([$slug, $label, $title, $excerpt, $content, $status]);
                $flash = "Postingan baru '$title' berhasil diterbitkan.";
            }
        }
    } elseif ($act === 'delete_post') {
        $pdo->prepare("DELETE FROM blog_posts WHERE id = ?")->execute([(int)($_POST['id'] ?? 0)]);
        $flash = "Postingan dihapus.";
    }
}

$all_posts = $pdo->query("SELECT * FROM blog_posts ORDER BY id DESC")->fetchAll();
$edit_post = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $s->execute([(int)$_GET['edit']]);
    $edit_post = $s->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Blog &amp; Info Random - ROYSTHEA77</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <header>
    <a href="../admin/index.php">Admin ROYSTHEA77</a>
    <nav>
      <a href="../admin/index.php">Ringkasan</a>
      <a href="../admin/categories.php">Kategori</a>
      <a href="../admin/products.php">Produk</a>
      <a href="../admin/transactions.php">Transaksi</a>
      <a href="manage.php" class="active">Blog / Info</a>
      <a href="index.php" target="_blank">Lihat Blog &rarr;</a>
    </nav>
  </header>
  <div class="container">
    <?php if ($flash): ?><div class="flash"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
    <div class="grid-2">
      <div class="card">
        <h3><?= $edit_post ? 'Edit Postingan Blog' : 'Tulis Info Random / Artikel Baru' ?></h3>
        <form method="POST">
          <input type="hidden" name="act" value="save_post">
          <input type="hidden" name="id" value="<?= $edit_post['id'] ?? 0 ?>">

          <div class="row-2">
            <div>
              <label>Label Kategori</label>
              <input type="text" name="category_label" value="<?= htmlspecialchars($edit_post['category_label'] ?? 'Info Random') ?>" required>
            </div>
            <div>
              <label>Slug URL (opsional)</label>
              <input type="text" name="slug" value="<?= htmlspecialchars($edit_post['slug'] ?? '') ?>" placeholder="otomatis-dari-judul">
            </div>
          </div>

          <label>Judul Artikel / Info</label>
          <input type="text" name="title" value="<?= htmlspecialchars($edit_post['title'] ?? '') ?>" required>

          <label>Ringkasan Singkat (tampil di kartu beranda)</label>
          <input type="text" name="excerpt" value="<?= htmlspecialchars($edit_post['excerpt'] ?? '') ?>" placeholder="Ringkasan 1-2 kalimat...">

          <label>Isi Lengkap Artikel</label>
          <textarea name="content" rows="7" style="width:100%; padding:10px; border:1.5px solid #cbd5e1; border-radius:8px; margin-bottom:12px; font-family:inherit;" required><?= htmlspecialchars($edit_post['content'] ?? '') ?></textarea>

          <label style="margin-bottom:12px;"><input type="checkbox" name="status" <?= (!isset($edit_post) || $edit_post['status']) ? 'checked' : '' ?>> Terbitkan di Beranda &amp; Blog</label>
          <button type="submit" class="btn"><?= $edit_post ? 'Simpan Perubahan' : '+ Terbitkan Artikel' ?></button>
          <?php if ($edit_post): ?><a href="manage.php" class="btn btn-cancel">Batal</a><?php endif; ?>
        </form>
      </div>

      <div class="card">
        <h3>Daftar Postingan (<?= count($all_posts) ?>)</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Label</th><th>Judul</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($all_posts as $p): ?>
              <tr>
                <td><span class="badge b-phys"><?= htmlspecialchars($p['category_label']) ?></span></td>
                <td><b><?= htmlspecialchars($p['title']) ?></b><br><small style="color:#64748b;"><?= $p['created_at'] ?></small></td>
                <td><span class="badge <?= $p['status'] ? 'b-on' : 'b-off' ?>"><?= $p['status'] ? 'Tayang' : 'Draft' ?></span></td>
                <td style="white-space:nowrap;">
                  <a href="manage.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus postingan ini?');">
                    <input type="hidden" name="act" value="delete_post">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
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
