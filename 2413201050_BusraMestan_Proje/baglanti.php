<?php
$baglanti = @new mysqli("localhost", "root", "", "medeniyetler_db");

// Türkçe karakter desteği  
@$baglanti->set_charset("utf8mb4");

if ($baglanti->connect_error) {
    exit($baglanti->connect_error);
} else {
    echo "Bağlantı başarılı!<br>";
}

// Çoklu veri çekme işlemi
$sql = "SELECT * FROM kullanicilar;"; // SQL komutu istenildiği gibi değiştirilebilir
$sonuc = $baglanti->query($sql);

if (!$sonuc) { // false dönerse hata yakala
    $hata = $baglanti->error;
} else {
    $toplam_miktar = $sonuc->num_rows;
}

// Tek veri çekme işlemi
$sql2 = "SELECT * FROM kullanicilar WHERE `id`=9;";
$sonuc2 = $baglanti->query($sql2);

if (!$sonuc2) { // false dönerse hata yakala
    $hata2 = $baglanti->error;
} else {
    $toplam_miktar2 = $sonuc2->num_rows;
}
?>