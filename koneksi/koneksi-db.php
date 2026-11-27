<?php
session_start();
$konfig = "mysql:host=localhost;dbname=db_kopi_katalog";


try {
    $koneksi = new PDO($konfig, "root", "");
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

?>
