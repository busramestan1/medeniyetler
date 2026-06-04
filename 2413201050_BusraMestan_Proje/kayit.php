<?php
session_start();
include("baglanti.php"); // Veritabanı bağlantısını ekle

$mesaj = ""; // Kullanıcıya geri bildirim vermek için mesaj değişkeni

// 📌 Kayıt işlemi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["kayit"])) {
    $ad = trim($_POST["ad"]);
    $soyad = trim($_POST["soyad"]);
    $kullanici_adi = trim($_POST["kullanici_adi"]);
    $email = trim($_POST["email"]);
    $sifre = password_hash(trim($_POST["sifre"]), PASSWORD_DEFAULT);

    // 📌 SQL güvenliği artırıldı
    $sorgu = "INSERT INTO kullanicilar (ad, soyad, kullanici_adi, email, sifre) VALUES (?, ?, ?, ?, ?)";
    $stmt = $baglanti->prepare($sorgu);

    if ($stmt) {
        $stmt->bind_param("sssss", $ad, $soyad, $kullanici_adi, $email, $sifre);
        if ($stmt->execute()) {
            header("Location: giris.php?success=1");
            $mesaj = "<p style='color: green;'>✅ Kayıt başarılı!</p>";
            exit();
        } else {
            $mesaj = "<p style='color: red;'>❌ Kayıt başarısız! Hata: " . $stmt->error . "</p>";
        }
    } else {
        $mesaj = "<p style='color: red;'>❌ Kayıt başarısız! Sorgu hazırlanamadı.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-container {
            width: 400px;
            margin: 100px auto;
            padding: 20px;
            background: #b08d57;
            /* ✅ Özel arka plan rengi */
            border-radius: 15px;
            text-align: center;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.3);
            color: white;
        }

        .form-group {
            background: rgba(255, 255, 255, 0.2);
            /* ✅ Form alanlarına özel açık arka plan */
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            background: rgba(255, 255, 255, 0.8);
            /* ✅ Textbox iç arka plan */
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #fff;
            color: red;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #ffcccc;
        }

        .alt-link {
            margin-top: 10px;
            display: block;
            color: white;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="form-container">
        <h1>📝 Kayıt Ol</h1>

        <?php echo $mesaj; ?> <!-- ✅ Kullanıcı geri bildirimi -->

        <form method="POST" action="kayit.php">
            <div class="form-group">
                <label>Adınız:</label>
                <input type="text" name="ad" required>
            </div>

            <div class="form-group">
                <label>Soyadınız:</label>
                <input type="text" name="soyad" required>
            </div>

            <div class="form-group">
                <label>Kullanıcı Adınız:</label>
                <input type="text" name="kullanici_adi" required>
            </div>

            <div class="form-group">
                <label>E-posta:</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Şifre:</label>
                <input type="password" name="sifre" required>
            </div>

            <button type="submit" name="kayit">Kaydol</button>

            <a class="alt-link" href="giris.php">Zaten hesabınız var mı? Giriş Yapın</a>
        </form>
    </div>

</body>

</html>