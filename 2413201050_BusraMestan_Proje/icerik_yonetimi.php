<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

// 📌 Tüm içerikleri çek
$sorgu_icerik = "SELECT id, medeniyet_adi, baslik, aciklama FROM icerikler ORDER BY id DESC";
$sonuc_icerik = $baglanti->query($sorgu_icerik);

$icerikler = [];
if ($sonuc_icerik) {
    while ($icerik = $sonuc_icerik->fetch_assoc()) {
        $icerikler[] = $icerik;
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>İçerik Yönetimi</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: #b08d57;
            text-align: center;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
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

        a {
            color: yellow;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .top-buttons {
            margin-bottom: 20px;
        }

        .top-buttons a {
            padding: 10px 20px;
            background-color: #705334;
            color: white;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }

        .top-buttons a:hover {
            background-color: #8c6b46;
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
        <h1>📝 İçerik Yönetimi</h1>

        <div class="top-buttons">
            <a href="icerik_ekle.php">➕ Yeni İçerik Ekle</a>
        </div>

        <?php
        if (!$sonuc_icerik) {
            echo "<p style='color: red;'>❌ Sorgu hatası: " . $baglanti->error . "</p>";
        } else {
            ?>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Medeniyet</th>
                    <th>Başlık</th>
                    <th>Açıklama</th>
                    <th>İşlem</th>
                </tr>
                <?php
                for ($i = 0; $i < count($icerikler); $i++) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($icerikler[$i]["id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($icerikler[$i]["medeniyet_adi"]) . "</td>";
                    echo "<td>" . htmlspecialchars($icerikler[$i]["baslik"]) . "</td>";
                    echo "<td>" . htmlspecialchars($icerikler[$i]["aciklama"]) . "</td>";
                    echo "<td>
                        <a href='icerik_duzenle.php?id=" . htmlspecialchars($icerikler[$i]["id"]) . "'>Düzenle</a> |
                        <a href='icerik_sil.php?id=" . htmlspecialchars($icerikler[$i]["id"]) . "' onclick='return confirm(\"Bu içeriği silmek istediğinize emin misiniz?\")'>Sil</a>
                      </td>";
                    echo "</tr>";
                }
                ?>
            </table>

        <?php } ?>
    </div>

</body>

</html>