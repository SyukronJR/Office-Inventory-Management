<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "manajemen_stok_kantor");

function getPDO() {
    $dsn = 'mysql:host=localhost;dbname=manajemen_stok_kantor;charset=utf8mb4';
    return new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

// Contoh penyesuaian redirect dari pages/admin/ ke root/halaman admin
// Jika form submit langsung ke config/function.php dari pages/admin/masuk.php:
$uploadDir = __DIR__ . '/../uploads/';