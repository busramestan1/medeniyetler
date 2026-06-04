<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad = $_POST["ad"];
    $soyad = $_POST["soyad"];
    $kullanici_adi = $_POST["kullanici_adi"];
    $email = $_POST["email"];
    $sifre = password_hash($_POST["sifre"], PASSWORD_DEFAULT); // Şifreyi güvenli şekilde hash'leyerek kaydet

    $sorgu = "INSERT INTO kullanicilar (ad, soyad, kullanici_adi, email, sifre) VALUES ('$ad', '$soyad', '$kullanici_adi', '$email', '$sifre')";

    if ($baglanti->query($sorgu) === TRUE) {
        echo "<p style='color: green;'>✅ Kullanıcı başarıyla eklendi!</p>";
        header("refresh:2; url=kullanici_yonetimi.php"); // 🚀 2 saniye sonra geri yönlendir
    } else {
        echo "<p style='color: red;'>❌ Hata: " . $baglanti->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Yeni Kullanıcı Ekle</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h1>➕ Yeni Kullanıcı Ekle</h1>

    <form action="kullanici_ekle.php" method="POST">
        <label>Ad:</label>
        <input type="text" name="ad" required><br>

        <label>Soyad:</label>
        <input type="text" name="soyad" required><br>

        <label>Kullanıcı Adı:</label>
        <input type="text" name="kullanici_adi" required><br>

        <label>E-posta:</label>
        <input type="email" name="email" required><br>

        <label>Şifre:</label>
        <input type="password" name="sifre" required><br>

        <button type="submit">Kullanıcı Ekle</button>
    </form>

    <p><a href="kullanici_yonetimi.php">⬅ Kullanıcı Yönetimine Geri Dön</a></p>
</body>

</html>