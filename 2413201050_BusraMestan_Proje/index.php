<?php
require_once 'baglanti.php'; // Veritabanı bağlantısını içe aktar

// Medeniyetleri çek
$sorgu = "SELECT * FROM medeniyetler";
$sonuc = $baglanti->query($sorgu);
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

    <main>
        <div class="resim-container-sutun">
            <!-- Sol Bölüm -->
            <div class="resim-sutun-index">
                <img src="images/img/res4.jpg" alt="Resim 1">
                <img src="images/img/res2.jpg" alt="Resim 2">
                <img src="images/img/res3.jpg" alt="Resim 3">
            </div>

            <!-- Kart Bölümü -->
            <div class="kart-container">
                <?php
                while ($medeniyet = $sonuc->fetch_assoc()) {
                    echo "<div class='kart'>";
                    echo "<h2>" . $medeniyet['isim'] . "</h2>";
                    echo "<p>" . substr($medeniyet['aciklama'], 0, 100) . "...</p>";
                    echo "<a href='detay.php?id=" . $medeniyet['id'] . "' class='btn'>Detaylar</a>";
                    echo "</div>";
                }
                ?>
            </div>

            <!-- Sağ Bölüm -->
            <div class="resim-sutun-index">
                <img src="images/img/res1.jpeg" alt="Resim 4">
                <img src="images/img/res5.jpg" alt="Resim 5">
                <img src="images/img/res7.jpg" alt="Resim 6">
            </div>
        </div>
    </main>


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