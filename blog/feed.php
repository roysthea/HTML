<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/model.php';

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'status' => 'ok',
    'posts'  => getLatestBlogPosts($pdo, 10)
], JSON_UNESCAPED_UNICODE);
