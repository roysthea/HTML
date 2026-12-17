<?php
function formatRupiah($amount) {
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}
function formatUsd($amount) {
    return '$' . number_format((float)$amount, 2) . ' USD';
}
