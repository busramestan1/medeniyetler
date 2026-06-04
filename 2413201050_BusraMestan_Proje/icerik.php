<?php
require_once 'baglanti.php'; // Veritabanı bağlantısı

// Güncellenmiş SQL sorgusu: `medeniyet_adi` sütununu kullanıyoruz
$sorgu = "SELECT i.medeniyet_adi, i.baslik, i.aciklama 
          FROM icerikler i
          ORDER BY i.medeniyet_adi, i.baslik";

$sonuc = $baglanti->query($sorgu);

// Eğer SQL sorgusu başarısız olursa hata göster
if (!$sonuc) {
    die("Veritabanı hatası: " . $baglanti->error);
}

// Medeniyetleri gruplamak için dizi oluştur
$medeniyetler = [];

while ($satir = $sonuc->fetch_assoc()) {
    $medeniyetler[$satir['medeniyet_adi']][] = $satir;
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Medeniyet İçerikleri</title>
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
        <?php foreach ($medeniyetler as $medeniyet_adi => $icerikler): ?>
            <section class="icerik-container">
                <h2><?php echo $medeniyet_adi; ?></h2>
                <table class="icerik-tablosu">
                    <tr>
                        <th>Başlık</th>
                        <th>Açıklama</th>
                    </tr>
                    <?php foreach ($icerikler as $icerik): ?>
                        <tr>
                            <td><?php echo $icerik['baslik']; ?></td>
                            <td><?php echo $icerik['aciklama']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </section>
        <?php endforeach; ?>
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