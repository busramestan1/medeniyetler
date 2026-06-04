<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

if (!isset($_GET["id"])) {
    echo "❌ Geçersiz medeniyet ID!";
}

$medeniyet_id = $_GET["id"];

// 📌 Silinecek medeniyetin resmini al
$sorgu_resim = "SELECT resim FROM medeniyetler WHERE id = $medeniyet_id";
$sonuc = $baglanti->query($sorgu_resim);
$medeniyet = $sonuc->fetch_assoc();

if ($medeniyet && !empty($medeniyet["resim"])) {
    unlink("images/" . $medeniyet["resim"]); // ✅ Resim dosyasını sil
}

// 📌 Medeniyeti veritabanından sil
$sorgu_sil = "DELETE FROM medeniyetler WHERE id = $medeniyet_id";
if ($baglanti->query($sorgu_sil)) {
    header("Location: medeniyet_yonetimi.php?success=1");
    exit();
} else {
    echo "❌ Silme işlemi sırasında hata oluştu!";
}
?>