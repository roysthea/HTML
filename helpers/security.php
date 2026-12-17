<?php
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
function generateRefId($prefix = 'TP77') {
    return $prefix . '-' . date('YmdHis') . '-' . rand(100, 999);
}
