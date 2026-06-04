<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

// 📌 Son eklenen 5 kullanıcıyı çek
$sorgu_kullanici = "SELECT id, kullanici_adi, email, kayit_tarihi FROM kullanicilar ORDER BY kayit_tarihi DESC LIMIT 5";
$sonuc_kullanici = $baglanti->query($sorgu_kullanici);
$kullanicilar = [];
while ($kullanici = $sonuc_kullanici->fetch_assoc()) {
    $kullanicilar[] = $kullanici;
}

// 📌 Son eklenen 5 içeriği çek
$sorgu_icerik = "SELECT id, medeniyet_adi, baslik, aciklama FROM icerikler ORDER BY id DESC LIMIT 5";
$sonuc_icerik = $baglanti->query($sorgu_icerik);
$icerikler = [];
while ($icerik = $sonuc_icerik->fetch_assoc()) {
    $icerikler[] = $icerik;
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Admin Paneli</title>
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

        a {
            color: yellow;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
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
        <h1>🔧 Admin Paneli</h1>

        <h2>👤 Son Eklenen 5 Kullanıcı</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Kullanıcı Adı</th>
                <th>E-posta</th>
                <th>Kayıt Tarihi</th>
            </tr>
            <?php for ($i = 0; $i < count($kullanicilar); $i++) { ?>
                <tr>
                    <td><?= htmlspecialchars($kullanicilar[$i]["id"]) ?></td>
                    <td><?= htmlspecialchars($kullanicilar[$i]["kullanici_adi"]) ?></td>
                    <td><?= htmlspecialchars($kullanicilar[$i]["email"]) ?></td>
                    <td><?= htmlspecialchars($kullanicilar[$i]["kayit_tarihi"]) ?></td>
                </tr>
            <?php } ?>
        </table>

        <h2>📜 Son Eklenen 5 İçerik</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Medeniyet</th>
                <th>Başlık</th>
                <th>Açıklama</th>
            </tr>
            <?php for ($i = 0; $i < count($icerikler); $i++) { ?>
                <tr>
                    <td><?= htmlspecialchars($icerikler[$i]["id"]) ?></td>
                    <td><?= htmlspecialchars($icerikler[$i]["medeniyet_adi"]) ?></td>
                    <td><?= htmlspecialchars($icerikler[$i]["baslik"]) ?></td>
                    <td><?= htmlspecialchars($icerikler[$i]["aciklama"]) ?></td>
                </tr>
            <?php } ?>
        </table>

    </div>

</body>

</html>