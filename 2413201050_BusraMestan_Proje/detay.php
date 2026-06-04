<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Detay Sayfası</title>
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
    <?php
    require_once 'baglanti.php';

    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $sorgu = "SELECT * FROM medeniyetler WHERE id = $id";
    $sonuc = $baglanti->query($sorgu);
    $medeniyet = $sonuc->fetch_assoc();
    // 📌 Yeni resim sütunu ile görselleri ekleyelim
    if (!empty($medeniyet['resim'])) {
        echo "<section class='resim-container2'>";
        echo "<div class='resim-kart2'>";
        echo '<img src="' . htmlspecialchars($medeniyet['resim'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($medeniyet['isim'], ENT_QUOTES, 'UTF-8') . '">';
        echo "</section>";
    } else {
        echo "<p>Bu medeniyet için henüz bir görsel eklenmemiş.</p>";
    }
    if (!$medeniyet) {
        echo "<p>Bu ID'ye ait medeniyet bulunamadı.</p>";
    } else {
        echo "<h1>" . htmlspecialchars($medeniyet['isim'], ENT_QUOTES, 'UTF-8') . "</h1>";
        echo "<h3>📍 Kuruluş Yılı: " . htmlspecialchars($medeniyet['kurulus_yili'], ENT_QUOTES, 'UTF-8') . "</h3>";
        echo "<h3>📍 Bulunduğu Bölge: " . htmlspecialchars($medeniyet['bulundugu_bolge'], ENT_QUOTES, 'UTF-8') . "</h3>";
        echo "<h3>📍 Tarihsel Gelişimi:</h3>";
        echo "<p>" . htmlspecialchars($medeniyet['aciklama'], ENT_QUOTES, 'UTF-8') . "</p>";



    }
    ?>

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