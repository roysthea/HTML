<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/model.php';

$posts = getAllPublishedPosts($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog &amp; Info Random - ROYSTHEA77</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="blog.css">
</head>
<body>
  <header class="mp-header">
    <div class="mp-header-inner">
      <a class="mp-guest-brand" href="../index.php">
        <span class="mp-logo-text">ROYSTHEA<span>77</span></span>
      </a>
      <div class="mp-header-right">
        <a class="mp-btn mp-btn-sm mp-btn-outline" href="../index.php">&larr; Beranda Toko</a>
        <?php if (!empty($_SESSION['is_admin'])): ?>
          <a class="mp-btn mp-btn-sm" href="manage.php">+ Kelola Blog</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main class="mp-container">
    <div class="mp-banner" style="margin-bottom:20px;">
      <h1 style="color:#1e293b;">Info Random &amp; Catatan <span style="color:#16a34a;">ROYSTHEA77</span></h1>
      <p>Artikel ringan, catatan perjalanan, tips transaksi, dan info terbaru seputar layanan toko.</p>
    </div>

    <div class="blog-grid">
      <?php if (empty($posts)): ?>
        <p style="color:#64748b;">Belum ada postingan blog yang diterbitkan.</p>
      <?php else: ?>
        <?php foreach ($posts as $p): ?>
          <article class="blog-card">
            <span class="blog-badge"><?= htmlspecialchars($p['category_label']) ?></span>
            <h2><a href="post.php?slug=<?= urlencode($p['slug']) ?>"><?= htmlspecialchars($p['title']) ?></a></h2>
            <p class="blog-excerpt"><?= htmlspecialchars($p['excerpt']) ?></p>
            <div class="blog-meta">
              <span><?= date('d M Y', strtotime($p['created_at'])) ?></span>
              <a href="post.php?slug=<?= urlencode($p['slug']) ?>">Baca Selengkapnya &rarr;</a>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
