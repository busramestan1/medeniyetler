<?php
session_start();
session_destroy(); // 📌 Tüm session verilerini sil
header("Location: giris.php"); // 📌 Çıkış yaptıktan sonra giriş sayfasına yönlendir
exit();
?>