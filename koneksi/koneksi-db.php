<?php
$koneksi = "mysql:host=localhost;dbname=db_kopi_katalog;charset=utf8mb4";

try {
    $pdo = new PDO($koneksi, "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
