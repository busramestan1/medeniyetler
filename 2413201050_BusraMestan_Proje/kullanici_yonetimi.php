<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

// 📌 Mevcut kullanıcıları veritabanından çek
$sorgu_kullanici = "SELECT id, ad, soyad, kullanici_adi, email FROM kullanicilar ORDER BY id DESC";
$sonuc_kullanici = $baglanti->query($sorgu_kullanici);

?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Yönetimi</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: #b08d57;
            /* Arka plan rengi */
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
        <h1>👤 Kullanıcı Yönetimi</h1>

        <div class="top-buttons">
            <a href="kullanici_ekle.php">➕ Yeni Kullanıcı Ekle</a>
        </div>

        <?php
        if (!$sonuc_kullanici) {
            echo "<p style='color: red;'>❌ Sorgu hatası: " . $baglanti->error . "</p>";
        } else {
            ?>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Ad</th>
                    <th>Soyad</th>
                    <th>Kullanıcı Adı</th>
                    <th>E-posta</th>
                    <th>İşlem</th>
                </tr>
                <?php
                while ($kullanici = $sonuc_kullanici->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($kullanici["id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($kullanici["ad"]) . "</td>";
                    echo "<td>" . htmlspecialchars($kullanici["soyad"]) . "</td>";
                    echo "<td>" . htmlspecialchars($kullanici["kullanici_adi"]) . "</td>";
                    echo "<td>" . htmlspecialchars($kullanici["email"]) . "</td>";
                    echo "<td>
                        <a href='kullanici_duzenle.php?id=" . htmlspecialchars($kullanici["id"]) . "'>Düzenle</a> |
                        <a href='kullanici_sil.php?id=" . htmlspecialchars($kullanici["id"]) . "' onclick='return confirm(\"Bu kullanıcıyı silmek istediğinize emin misiniz?\")'>Sil</a>
                      </td>";
                    echo "</tr>";
                }
                ?>
            </table>

        <?php } ?>
    </div>

</body>

</html>