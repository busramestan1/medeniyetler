<?php
session_start();
include("baglanti.php"); // Veritabanı bağlantısını ekle

$mesaj = ""; // Kullanıcıya geri bildirim vermek için mesaj değişkeni

// 📌 Giriş işlemi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["giris"])) {
    $kullanici_adi = trim($_POST["kullanici_adi"]);
    $sifre = trim($_POST["sifre"]);

    // 📌 SQL güvenliği artırıldı
    $sorgu = "SELECT * FROM kullanicilar WHERE kullanici_adi = ?";
    $stmt = $baglanti->prepare($sorgu);

    if ($stmt) {
        $stmt->bind_param("s", $kullanici_adi);
        $stmt->execute();
        $sonuc = $stmt->get_result();

        if ($sonuc->num_rows > 0) {
            $kullanici = $sonuc->fetch_assoc();

            // 📌 Şifre doğrulaması
            if (password_verify($sifre, $kullanici["sifre"])) {
                $_SESSION["kullanici"] = $kullanici["kullanici_adi"]; // Kullanıcı oturumunu aç

                // 📌 Yönetici yönlendirme kontrolü
                if ($kullanici["kullanici_adi"] === "yonetici") {
                    $_SESSION["admin"] = true;
                    header("Location: admin_panel.php"); // ✅ Yönetim paneline yönlendir
                    exit();
                } else {
                    header("Location: index.php"); // ✅ Normal kullanıcıyı yönlendir
                    exit();
                }
            } else {
                $mesaj = "<p style='color: red;'>❌ Şifre yanlış!</p>";
            }
        } else {
            $mesaj = "<p style='color: red;'>❌ Kullanıcı adı bulunamadı!</p>";
        }
    } else {
        $mesaj = "<p style='color: red;'>❌ Giriş işlemi başarısız!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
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
        <h1>🔑 Giriş Yap</h1>

        <?php echo $mesaj; ?> <!-- ✅ Kullanıcı geri bildirimi -->

        <form method="POST" action="giris.php">
            <div class="form-group">
                <label>Kullanıcı Adı:</label>
                <input type="text" name="kullanici_adi" required>
            </div>

            <div class="form-group">
                <label>Şifre:</label>
                <input type="password" name="sifre" required>
            </div>

            <button type="submit" name="giris">Giriş Yap</button>

            <a class="alt-link" href="kayit.php">Hesabınız yok mu? Kaydolun</a>
        </form>
    </div>

</body>

</html>