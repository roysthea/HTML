<?php
function getLatestBlogPosts($pdo, $limit = 3) {
    try {
        $stmt = $pdo->prepare("SELECT id, slug, category_label, title, excerpt, created_at FROM blog_posts WHERE status = 1 ORDER BY id DESC LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getAllPublishedPosts($pdo) {
    try {
        return $pdo->query("SELECT id, slug, category_label, title, excerpt, created_at FROM blog_posts WHERE status = 1 ORDER BY id DESC")->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getPostBySlug($pdo, $slug) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND status = 1 LIMIT 1");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

function makeBlogSlug($text) {
    $slug = strtolower(trim((string)$text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug ?: ('post-' . time());
}
