<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

// 📌 Medeniyetleri ve resimleri çek
$sorgu_medeniyet = "SELECT id, isim, aciklama, bulundugu_bolge, kurulus_yili, resim FROM medeniyetler ORDER BY id DESC";
$sonuc_medeniyet = $baglanti->query($sorgu_medeniyet);
$medeniyetler = [];
while ($medeniyet = $sonuc_medeniyet->fetch_assoc()) {
    // 📌 Resim yolunu kontrol et ve düzelt
    if (!empty($medeniyet["resim"]) && strpos($medeniyet["resim"], "images/") === false) {
        $medeniyet["resim"] = "images/" . $medeniyet["resim"];
    }
    $medeniyetler[] = $medeniyet;
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Medeniyet Yönetimi</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: #b08d57;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
            text-align: center;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background-color: #8c6b46;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid white;
        }

        th {
            background-color: #705334;
            font-weight: bold;
        }

        img {
            width: 100px;
            height: auto;
            border-radius: 5px;
        }

        .navbar {
            background-color: #705334;
            padding: 10px;
            text-align: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 5px;
        }

        .navbar a:hover {
            background-color: #8c6b46;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <a href="admin_panel.php">🏠 Admin Paneli</a>
        <a href="icerik_yonetimi.php">📜 İçerik Yönetimi</a>
        <a href="kullanici_yonetimi.php">👤 Kullanıcı Yönetimi</a>
        <a href="admin_mesajlar.php">📩 Gelen Mesajlar</a>
        <a href="medeniyet_yonetimi.php">🏺 Medeniyet Yönetimi</a>
        <a href="cikis.php">🚪 Çıkış Yap</a>
    </div>
    <div class="container">
        <h1>🏺 Medeniyet Yönetimi</h1>
        <a href="medeniyet_ekle.php">➕ Yeni Medeniyet Ekle</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Medeniyet Adı</th>
                <th>Açıklama</th>
                <th>Bölge</th>
                <th>Kuruluş Yılı</th>
                <th>Resim</th>
                <th>İşlem</th>
            </tr>
            <?php foreach ($medeniyetler as $medeniyet) { ?>
                <tr>
                    <td><?= htmlspecialchars($medeniyet["id"]) ?></td>
                    <td><?= htmlspecialchars($medeniyet["isim"]) ?></td>
                    <td><?= htmlspecialchars($medeniyet["aciklama"]) ?></td>
                    <td><?= htmlspecialchars($medeniyet["bulundugu_bolge"]) ?></td>
                    <td><?= htmlspecialchars($medeniyet["kurulus_yili"]) ?></td>
                    <td>
                        <?php
                        if (!empty($medeniyet["resim"])) {
                            // **Dosya yolundaki `\` karakterlerini `/` ile değiştir**
                            $medeniyet["resim"] = str_replace("\\", "/", $medeniyet["resim"]);

                            // **Eğer "images/" klasörü eksikse, ekleyelim**
                            if (strpos($medeniyet["resim"], "images/") === false) {
                                $medeniyet["resim"] = "images/" . $medeniyet["resim"];
                            }

                            // **Dosya fiziksel olarak klasörde varsa görüntüle**
                            if (file_exists($medeniyet["resim"])) { ?>
                                <img src="<?= htmlspecialchars($medeniyet["resim"]) ?>"
                                    alt="<?= htmlspecialchars($medeniyet["isim"]) ?>">
                            <?php } else { ?>
                                <p>⚠️ Resim bulunamadı</p>
                            <?php }
                        } else { ?>
                            <p>Resim eklenmedi</p>
                        <?php } ?>
                    </td>
                    <td>
                        <a href='medeniyet_duzenle.php?id=<?= htmlspecialchars($medeniyet["id"]) ?>'>Düzenle</a> |
                        <a href='medeniyet_sil.php?id=<?= htmlspecialchars($medeniyet["id"]) ?>'
                            onclick='return confirm("Bu medeniyeti silmek istediğinize emin misiniz?")'>Sil</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>

</html>