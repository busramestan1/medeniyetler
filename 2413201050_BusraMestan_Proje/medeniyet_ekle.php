<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

// 📌 Form gönderildi mi?
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isim = $_POST["isim"];
    $aciklama = $_POST["aciklama"];
    $bolge = $_POST["bulundugu_bolge"];
    $kurulus_yili = $_POST["kurulus_yili"];

    // 📌 Resim yükleme işlemi
    $dosyaAdi = $_FILES["resim"]["name"];
    $dosyaYolu = "images/" . basename($dosyaAdi); // ✅ images/ klasörü eklendi

    if (move_uploaded_file($_FILES["resim"]["tmp_name"], $dosyaYolu)) {
        // 📌 Medeniyeti veritabanına kaydet
        $sorgu = "INSERT INTO medeniyetler (isim, aciklama, bulundugu_bolge, kurulus_yili, resim) VALUES (?, ?, ?, ?, ?)";
        $stmt = $baglanti->prepare($sorgu);
        $stmt->bind_param("sssss", $isim, $aciklama, $bolge, $kurulus_yili, $dosyaYolu); // ✅ Dosya yoluna "images/" eklendi

        if ($stmt->execute()) {
            header("Location: medeniyet_yonetimi.php?success=1");
            exit();
        } else {
            $hata = "❌ Medeniyet eklenirken hata oluştu!";
        }
    } else {
        $hata = "❌ Resim yüklenirken hata oluştu!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Medeniyet Ekle</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h1>➕ Yeni Medeniyet Ekle</h1>

        <?php if (isset($hata)) { ?>
            <p style="color: red;"><?= $hata ?></p>
        <?php } ?>

        <form method="POST" action="medeniyet_ekle.php" enctype="multipart/form-data">
            <label>Medeniyet Adı:</label>
            <input type="text" name="isim" required>

            <label>Açıklama:</label>
            <textarea name="aciklama" required></textarea>

            <label>Bulunduğu Bölge:</label>
            <input type="text" name="bulundugu_bolge" required>

            <label>Kuruluş Yılı:</label>
            <input type="number" name="kurulus_yili" required>

            <label>Resim Seç:</label>
            <input type="file" name="resim" accept="image/*" required>

            <button type="submit">Ekle</button>
        </form>
        <p><a href="medeniyet_yonetimi.php">🔙 Medeniyet Yönetimine Geri Dön</a></p>
    </div>
</body>

</html>