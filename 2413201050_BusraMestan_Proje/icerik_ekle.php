<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medeniyet_adi = trim($_POST["medeniyet_adi"]);
    $baslik = trim($_POST["baslik"]);
    $aciklama = trim($_POST["aciklama"]);

    if (!empty($medeniyet_adi) && !empty($baslik) && !empty($aciklama)) {
        $sorgu_ekle = "INSERT INTO icerikler (medeniyet_adi, baslik, aciklama) VALUES (?, ?, ?)";
        $stmt = $baglanti->prepare($sorgu_ekle);
        $stmt->bind_param("sss", $medeniyet_adi, $baslik, $aciklama);

        if ($stmt->execute()) {
            echo "<p style='color: green;'>✅ İçerik başarıyla eklendi!</p>";
        } else {
            echo "<p style='color: red;'>❌ İçerik ekleme başarısız: " . $baglanti->error . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color: red;'>❌ Lütfen tüm alanları doldurun!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>İçerik Ekle</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: #b08d57;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 50%;
            margin: auto;
            padding: 20px;
            background-color: #8c6b46;
            border-radius: 10px;
            color: white;
            text-align: left;
            /* 📌 Form içeriğini sola hizala */
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            /* 📌 Textbox ile arasındaki boşluğu azalt */
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            /* 📌 Daha kompakt hale getir */
        }

        button {
            padding: 10px 20px;
            background-color: #705334;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #8c6b46;
        }

        a {
            color: yellow;
            text-decoration: none;
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>➕ Yeni İçerik Ekle</h1>
        <form method="POST">
            <label for="medeniyet_adi">Medeniyet Adı:</label>
            <input type="text" name="medeniyet_adi" placeholder="Örneğin: Antik Mısır" required>

            <label for="baslik">Başlık:</label>
            <input type="text" name="baslik" placeholder="İçerik başlığı" required>

            <label for="aciklama">Açıklama:</label>
            <textarea name="aciklama" placeholder="İçeriğe ait detaylar" required></textarea>

            <button type="submit">İçeriği Kaydet</button>
        </form>
        <a href="icerik_yonetimi.php">⬅ İçerik Yönetimine Geri Dön</a>
    </div>

</body>

</html>