<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

if (!isset($_GET["id"])) {
    die("❌ Geçersiz medeniyet ID!");
}

$medeniyet_id = $_GET["id"];

// 📌 Medeniyet bilgilerini çek
$sorgu_medeniyet = "SELECT isim, aciklama, bulundugu_bolge, kurulus_yili, resim FROM medeniyetler WHERE id = ?";
$stmt = $baglanti->prepare($sorgu_medeniyet);
$stmt->bind_param("i", $medeniyet_id);
$stmt->execute();
$sonuc = $stmt->get_result();
$medeniyet = $sonuc->fetch_assoc();

if (!$medeniyet) {
    die("❌ Medeniyet bulunamadı!");
}

// 📌 Form gönderildi mi?
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isim = $_POST["isim"];
    $aciklama = $_POST["aciklama"];
    $bolge = $_POST["bulundugu_bolge"];
    $kurulus_yili = $_POST["kurulus_yili"];
    $yeni_resim = $_FILES["resim"]["name"];

    // 📌 Eğer yeni resim yüklenmişse
    if (!empty($yeni_resim)) {
        $dosyaYolu = "images/" . basename($yeni_resim);

        // 📌 Yeni resmi yükleyelim
        if (move_uploaded_file($_FILES["resim"]["tmp_name"], $dosyaYolu)) {
            // 📌 Eski resmi sil
            if (!empty($medeniyet["resim"]) && file_exists("images/" . $medeniyet["resim"])) {
                unlink("images/" . $medeniyet["resim"]);
            }

            // 📌 Güncelleme sorgusu yeni resimle birlikte
            $sorgu_guncelle = "UPDATE medeniyetler SET isim = ?, aciklama = ?, bulundugu_bolge = ?, kurulus_yili = ?, resim = ? WHERE id = ?";
            $stmt = $baglanti->prepare($sorgu_guncelle);
            $dosyaYolu = "images/" . $yeni_resim; // Tam dosya yolunu oluştur
            $stmt->bind_param("sssssi", $isim, $aciklama, $bolge, $kurulus_yili, $dosyaYolu, $medeniyet_id);
        } else {
            $hata = "❌ Resim yüklenirken hata oluştu!";
        }
    } else {
        // 📌 Güncelleme sorgusu mevcut resimle
        $sorgu_guncelle = "UPDATE medeniyetler SET isim = ?, aciklama = ?, bulundugu_bolge = ?, kurulus_yili = ? WHERE id = ?";
        $stmt = $baglanti->prepare($sorgu_guncelle);
        $stmt->bind_param("ssssi", $isim, $aciklama, $bolge, $kurulus_yili, $medeniyet_id);
    }

    if ($stmt->execute()) {
        header("Location: medeniyet_yonetimi.php?success=1");
        exit();
    } else {
        $hata = "❌ Güncelleme sırasında hata oluştu!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Medeniyet Düzenle</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h1>✏️ Medeniyet Düzenle</h1>

        <?php if (isset($hata)) { ?>
            <p style="color: red;"><?= $hata ?></p>
        <?php } ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <label>Medeniyet Adı:</label>
            <input type="text" name="isim" value="<?= htmlspecialchars($medeniyet["isim"]) ?>" required>

            <label>Açıklama:</label>
            <textarea name="aciklama" required><?= htmlspecialchars($medeniyet["aciklama"]) ?></textarea>

            <label>Bulunduğu Bölge:</label>
            <input type="text" name="bulundugu_bolge" value="<?= htmlspecialchars($medeniyet["bulundugu_bolge"]) ?>"
                required>

            <label>Kuruluş Yılı:</label>
            <input type="number" name="kurulus_yili" value="<?= htmlspecialchars($medeniyet["kurulus_yili"]) ?>"
                required>

            <label>Mevcut Resim:</label>
            <?php if (!empty($medeniyet["resim"])) {
                // **Dosya yolundaki `\` karakterlerini `/` ile değiştir**
                $medeniyet["resim"] = str_replace("\\", "/", $medeniyet["resim"]);

                // **Eğer "images/" klasörü eksikse, ekleyelim**
                if (strpos($medeniyet["resim"], "images/") === false) {
                    $medeniyet["resim"] = "images/" . $medeniyet["resim"];
                }

                // **Dosya gerçekten mevcutsa görüntüle**
                if (file_exists($medeniyet["resim"])) { ?>
                    <img src="<?= htmlspecialchars($medeniyet["resim"]) ?>" width="150px" alt="Mevcut Resim">
                <?php } else { ?>
                    <p>⚠️ Resim bulunamadı</p>
                <?php }
            } else { ?>
                <p>Resim eklenmemiş</p>
            <?php } ?>

            <label>Yeni Resim Seç:</label>
            <input type="file" name="resim" accept="image/*">

            <button type="submit">Kaydet</button>
        </form>
        <p><a href="medeniyet_yonetimi.php">🔙 Medeniyet Yönetimine Geri Dön</a></p>
    </div>
</body>

</html>