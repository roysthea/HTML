<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/model.php';

$slug = trim($_GET['slug'] ?? '');
$post = $slug ? getPostBySlug($pdo, $slug) : null;

if (!$post) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($post['title']) ?> - ROYSTHEA77</title>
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
        <a class="mp-btn mp-btn-sm mp-btn-outline" href="index.php">&larr; Semua Artikel</a>
        <a class="mp-btn mp-btn-sm" href="../index.php">Belanja</a>
      </div>
    </div>
  </header>

  <main class="mp-container" style="max-width:760px;">
    <article class="blog-single">
      <span class="blog-badge"><?= htmlspecialchars($post['category_label']) ?></span>
      <h1><?= htmlspecialchars($post['title']) ?></h1>
      <div class="blog-single-date">Diterbitkan pada <?= date('d F Y, H:i', strtotime($post['created_at'])) ?> WIB</div>
      <div class="blog-single-body"><?= nl2br(htmlspecialchars($post['content'])) ?></div>
    </article>
  </main>
</body>
</html>
