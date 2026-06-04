<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

// 📌 İçeriği silme işlemi
if (isset($_GET["id"])) {
    $icerik_id = intval($_GET["id"]);

    // 📌 İçeriği veritabanından sil
    $sorgu_sil = "DELETE FROM icerikler WHERE id = ?";
    $stmt = $baglanti->prepare($sorgu_sil);
    $stmt->bind_param("i", $icerik_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ İçerik başarıyla silindi!');
                window.location.href = 'icerik_yonetimi.php';
              </script>";
    } else {
        echo "<p style='color: red;'>❌ Silme işlemi başarısız: " . $baglanti->error . "</p>";
    }

    $stmt->close();
} else {
    echo "<p style='color: red;'>❌ Geçersiz içerik ID!</p>";
}
?>