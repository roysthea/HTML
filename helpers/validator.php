<?php
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
function cleanPhone($phone) {
    return preg_replace('/[^0-9+]/', '', (string)$phone);
}
