<?php
require_once __DIR__ . '/model.php';
$home_posts = getLatestBlogPosts($pdo, 3);
?>
<section class="mp-box blog-home-section">
  <div class="mp-step" style="justify-content:space-between; margin-bottom:14px;">
    <span>Info Random &amp; Catatan Terbaru</span>
    <a class="mp-btn mp-btn-sm mp-btn-outline" href="blog/index.php">Semua Artikel &rarr;</a>
  </div>

  <?php if (empty($home_posts)): ?>
    <p style="font-size:13px; color:#64748b;">Belum ada info terbaru. Admin dapat menambahkannya melalui menu <b>Kelola Blog</b>.</p>
  <?php else: ?>
    <div class="blog-home-grid">
      <?php foreach ($home_posts as $bp): ?>
        <a class="blog-dark-card" href="blog/post.php?slug=<?= urlencode($bp['slug']) ?>">
          <span class="blog-pill"><?= htmlspecialchars($bp['category_label']) ?></span>
          <h3><?= htmlspecialchars($bp['title']) ?></h3>
          <p><?= htmlspecialchars($bp['excerpt']) ?></p>
          <div class="blog-card-foot">
            <span><?= date('M d, Y', strtotime($bp['created_at'])) ?></span>
            <span>Baca &rarr;</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
