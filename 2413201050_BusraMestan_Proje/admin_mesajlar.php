<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

// 📌 Son eklenen 10 mesajı çek
$sorgu_mesaj = "SELECT id, ad,soyad ,email, mesaj, tarih FROM iletisim ORDER BY tarih DESC LIMIT 10";
$sonuc_mesaj = $baglanti->query($sorgu_mesaj);
$mesajlar = [];
while ($mesaj = $sonuc_mesaj->fetch_assoc()) {
    $mesajlar[] = $mesaj;
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Gelen Mesajlar</title>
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
        <h1>📩 Gelen Mesajlar</h1>

        <table>
            <tr>
                <th>ID</th>
                <th>Ad</th>
                <th>Soyad</th>
                <th>E-posta</th>
                <th>Mesaj</th>
                <th>Tarih</th>
            </tr>
            <?php for ($i = 0; $i < count($mesajlar); $i++) { ?>
                <tr>
                    <td><?= htmlspecialchars($mesajlar[$i]["id"]) ?></td>
                    <td><?= htmlspecialchars($mesajlar[$i]["ad"]) ?></td>
                    <td><?= htmlspecialchars($mesajlar[$i]["soyad"]) ?></td>
                    <td><?= htmlspecialchars($mesajlar[$i]["email"]) ?></td>
                    <td><?= htmlspecialchars($mesajlar[$i]["mesaj"]) ?></td>
                    <td><?= htmlspecialchars($mesajlar[$i]["tarih"]) ?></td>
                </tr>
            <?php } ?>
        </table>

    </div>

</body>

</html>