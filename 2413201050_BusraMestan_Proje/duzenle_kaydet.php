<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $ad = $_POST["ad"];
    $soyad = $_POST["soyad"];
    $kullanici_adi = $_POST["kullanici_adi"];
    $email = $_POST["email"];

    $sorgu = "UPDATE kullanicilar SET ad='$ad', soyad='$soyad', kullanici_adi='$kullanici_adi', email='$email' WHERE id='$id'";

    if ($baglanti->query($sorgu) === TRUE) {
        echo "<p style='color: green;'>✅ Kullanıcı başarıyla güncellendi!</p>";
        header("refresh:2; url=admin_panel.php"); // 🚀 2 saniye sonra geri yönlendir
    } else {
        echo "<p style='color: red;'>❌ Hata: " . $baglanti->error . "</p>";
    }
}
?>