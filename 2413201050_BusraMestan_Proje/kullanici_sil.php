<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sorgu = "DELETE FROM kullanicilar WHERE id='$id'";

    if ($baglanti->query($sorgu) === TRUE) {
        header("Location: kullanici_yonetimi.php"); // 🚀 Silme başarılı, admin paneline dön
    } else {
        echo "Hata: " . $baglanti->error;
    }
}
?>