<?php
session_start();

// Auto-detect environment: localhost = dev, otherwise = production
if ($_SERVER['HTTP_HOST'] === 'localhost' || strpos($_SERVER['HTTP_HOST'], '127.') === 0) {
    $site_path = 'http://' . $_SERVER['HTTP_HOST'] . '/setandserve/';
}
else {
    $site_path = 'https://www.setandservecatering.com/';
}

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'th';
}
?>