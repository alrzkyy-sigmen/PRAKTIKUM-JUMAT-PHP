<?php
include 'koneksi/koneksi-db.php';
$iD = $_GET['id']??'';
if(isset($iD)) {
    $query = "DELETE FROM tb_menu where id_menu = :id_menu";
    $komando=$koneksi->prepare($query);
    $liat=$komando->fetchAll(PDO::FETCH_ASSOC);
    header("location:index.php");
    exit();                                                                                                         
}
?>