<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

// 📌 ID üzerinden içeriği çek
if (isset($_GET["id"])) {
    $icerik_id = intval($_GET["id"]);
    $sorgu_icerik = "SELECT medeniyet_adi, baslik, aciklama FROM icerikler WHERE id = ?";
    $stmt = $baglanti->prepare($sorgu_icerik);
    $stmt->bind_param("i", $icerik_id);
    $stmt->execute();
    $sonuc = $stmt->get_result();
    $icerik = $sonuc->fetch_assoc();
    $stmt->close();

    if (!$icerik) {
        echo "<p style='color: red;'>❌ İçerik bulunamadı!</p>";
        exit();
    }
} else {
    echo "<p style='color: red;'>❌ Geçersiz içerik ID!</p>";
    exit();
}

// 📌 İçeriği güncelle
$basariMesaji = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $medeniyet_adi = trim($_POST["medeniyet_adi"]);
    $baslik = trim($_POST["baslik"]);
    $aciklama = trim($_POST["aciklama"]);

    if (!empty($medeniyet_adi) && !empty($baslik) && !empty($aciklama)) {
        $sorgu_guncelle = "UPDATE icerikler SET medeniyet_adi = ?, baslik = ?, aciklama = ? WHERE id = ?";
        $stmt = $baglanti->prepare($sorgu_guncelle);
        $stmt->bind_param("sssi", $medeniyet_adi, $baslik, $aciklama, $icerik_id);

        if ($stmt->execute()) {
            $basariMesaji = "✅ İçerik başarıyla güncellendi!";
        } else {
            echo "<p style='color: red;'>❌ Güncelleme başarısız: " . $baglanti->error . "</p>";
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
    <title>İçerik Düzenle</title>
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
        }

        .message-box {
            display: none;
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            margin-bottom: 15px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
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

    <script>
        function showSuccessMessage() {
            const messageBox = document.getElementById("successMessage");
            messageBox.style.display = "block";
            setTimeout(() => {
                window.location.href = "icerik_yonetimi.php";
            }, 2000); // 📌 2 saniye sonra yönlendir
        }
    </script>
</head>

<body>

    <div class="container">
        <h1>📝 İçerik Düzenle</h1>

        <?php if ($basariMesaji): ?>
            <div id="successMessage" class="message-box"><?= htmlspecialchars($basariMesaji) ?></div>
            <script> showSuccessMessage(); </script>
        <?php endif; ?>

        <form method="POST">
            <label for="medeniyet_adi">Medeniyet Adı:</label>
            <input type="text" name="medeniyet_adi" value="<?= htmlspecialchars($icerik['medeniyet_adi']) ?>" required>

            <label for="baslik">Başlık:</label>
            <input type="text" name="baslik" value="<?= htmlspecialchars($icerik['baslik']) ?>" required>

            <label for="aciklama">Açıklama:</label>
            <textarea name="aciklama" required><?= htmlspecialchars($icerik['aciklama']) ?></textarea>

            <button type="submit">İçeriği Güncelle</button>
        </form>
        <a href="icerik_yonetimi.php">⬅ İçerik Yönetimine Geri Dön</a>
    </div>

</body>

</html>