<?php
function getActiveProducts($pdo) {
    return $pdo->query("SELECT * FROM products WHERE status = 1 ORDER BY price_idr ASC")->fetchAll();
}
function getActiveCategories($pdo) {
    return $pdo->query("SELECT * FROM categories WHERE status = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
}
