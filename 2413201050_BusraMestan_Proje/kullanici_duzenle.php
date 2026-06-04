<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: kullanici.php");
    exit();
}

include("baglanti.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sorgu = "SELECT * FROM kullanicilar WHERE id='$id'";
    $sonuc = $baglanti->query($sorgu);
    $kullanici = $sonuc->fetch_assoc();
}

// 📌 Form gönderildi mi?
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $ad = $_POST["ad"];
    $soyad = $_POST["soyad"];
    $kullanici_adi = $_POST["kullanici_adi"];
    $email = $_POST["email"];

    $sorgu_guncelle = "UPDATE kullanicilar SET ad='$ad', soyad='$soyad', kullanici_adi='$kullanici_adi', email='$email' WHERE id='$id'";

    if ($baglanti->query($sorgu_guncelle) === TRUE) {
        $_SESSION["mesaj"] = "✅ Kullanıcı bilgileri başarıyla güncellendi!";
        $_SESSION["mesaj_tipi"] = "basarili";
        header("Refresh: 3; URL=kullanici_yonetimi.php");
    } else {
        $_SESSION["mesaj"] = "❌ Güncelleme sırasında hata oluştu!";
        $_SESSION["mesaj_tipi"] = "hata";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Düzenleme</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .mesaj {
            padding: 10px;
            text-align: center;
            font-weight: bold;
            border-radius: 5px;
            display: none;
            width: fit-content;
            margin: 10px auto;
        }

        .basarili {
            background-color: #4CAF50;
            color: white;
            display: block;
        }

        .hata {
            background-color: #FF5733;
            color: white;
            display: block;
        }
    </style>
</head>

<body>
    <h1>🔧 Kullanıcı Düzenleme</h1>

    <?php if (isset($_SESSION["mesaj"])) { ?>
        <p class="mesaj <?= $_SESSION['mesaj_tipi'] ?>"><?= $_SESSION["mesaj"] ?></p>
        <?php unset($_SESSION["mesaj"]);
        unset($_SESSION["mesaj_tipi"]); ?>
    <?php } ?>

    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo $kullanici['id']; ?>">
        <label>Ad:</label>
        <input type="text" name="ad" value="<?php echo $kullanici['ad']; ?>" required><br>

        <label>Soyad:</label>
        <input type="text" name="soyad" value="<?php echo $kullanici['soyad']; ?>" required><br>

        <label>Kullanıcı Adı:</label>
        <input type="text" name="kullanici_adi" value="<?php echo $kullanici['kullanici_adi']; ?>" required><br>

        <label>E-posta:</label>
        <input type="email" name="email" value="<?php echo $kullanici['email']; ?>" required><br>

        <button type="submit">Güncelle</button>
    </form>

    <p><a href="kullanici_yonetimi.php">🔙 Kullanıcı Yönetimine Geri Dön</a></p>
</body>

</html>