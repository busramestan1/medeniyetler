<?php
include("baglanti.php"); // Veritabanı bağlantısını ekle

$mesajSonuc = ""; // Başlangıçta boş olacak

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad = $_POST["ad"];
    $soyad = $_POST["soyad"];
    $email = $_POST["email"];
    $mesaj = $_POST["mesaj"];

    // SQL sorgusunu çalıştır
    $sorgu = "INSERT INTO iletisim (ad, soyad, email, mesaj) VALUES ('$ad', '$soyad', '$email', '$mesaj')";

    if ($baglanti->query($sorgu) === TRUE) {
        $mesajSonuc = "<p style='color: green;'>Mesaj başarıyla gönderildi!</p>"; // Başarı mesajı
    } else {
        $mesajSonuc = "<p style='color: red;'>Mesaj gönderilirken hata oluştu!</p>"; // Hata mesajı
    }
}
?>

<!DOCTYPE html>
<html lang="tr">


<head>
    <meta charset="UTF-8">
    <title>Tarihi Medeniyetler</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>🌍 Tarihi Medeniyetler</h1>
        <nav>
            <ul>
                <li><a href="index.php">Ana Sayfa</a></li>
                <li><a href="hakkinda.php">Hakkımızda</a></li>
                <li><a href="icerik.php">İçerikler</a></li>
                <li><a href="iletisim.php">İletişim</a></li>
                <li class="giris-btn"><a href="giris.php">Giriş Yap</a></li>
            </ul>
        </nav>
    </header>

    <section class="iletisim">
        <h2>Bize Ulaşın</h2>

        <!-- Mesaj Sonucunu Göster -->
        <div class="mesajSonuc">
            <?php echo $mesajSonuc; ?>
        </div>

        <form action="" method="POST">
            <label>Adınız:</label>
            <input type="text" name="ad" required>

            <label>Soyadınız:</label>
            <input type="text" name="soyad" required>

            <label>E-posta:</label>
            <input type="email" name="email" required>

            <label>Mesajınız:</label>
            <textarea name="mesaj" required></textarea>

            <button type="submit">Gönder</button>
        </form>
    </section>

    <footer>
        <div class="footer-container">
            <p>© 2025 Tarihi Medeniyetler Web Sitesi</p>
            <p>Büşra MESTAN | 2413201050</p>
            <p><strong>İletişim:</strong> info@medeniyetler.com | +90 111 222 33 44</p>
            <div class="social-icons">
                <a href="#"><img src="images/face.png" alt="Facebook"></a>
                <a href="#"><img src="images/xx.png" alt="X"></a>
                <a href="#"><img src="images/instagram.png" alt="Instagram" class="instagram"></a>
            </div>
        </div>
    </footer>
</body>

</html>