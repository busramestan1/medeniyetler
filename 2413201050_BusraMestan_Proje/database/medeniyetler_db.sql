-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 09 Haz 2025, 22:56:13
-- Sunucu sürümü: 5.7.36
-- PHP Sürümü: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `medeniyetler_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `icerikler`
--

CREATE TABLE `icerikler` (
  `id` int(11) NOT NULL,
  `baslik` varchar(255) NOT NULL,
  `aciklama` text,
  `tarih` date DEFAULT NULL,
  `medeniyet_adi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Tablo döküm verisi `icerikler`
--

INSERT INTO `icerikler` (`id`, `baslik`, `aciklama`, `tarih`, `medeniyet_adi`) VALUES
(1, 'Hiyeroglifler ve Yazının Doğuşu', 'Antik Mısır, yazının geliştiği ilk medeniyetlerden biridir. Hiyeroglifler, taş tabletler ve papirüsler üzerine yazılarak tarih boyunca bilgi aktarımını sağladı.', '2025-05-09', 'Antik Mısır'),
(2, 'Roma Mimarisi ve Mühendislik Harikaları', 'Roma İmparatorluğu, su kemerleri, yollar ve devasa yapılar inşa ederek mühendislikte çığır açtı. Kolezyum ve Pantheon gibi yapılar, Roma’nın mimari dehasını gösteriyor.', '2025-05-09', 'Roma İmparatorluğu'),
(3, 'Piramitler ve Ölümsüzlük İnancı', 'Antik Mısır, firavunların ölümsüzlüğe ulaşmak için devasa piramitler inşa ettirdiği bir medeniyetti. Mumyalama teknikleri ve ölüm sonrası yaşam inancı, Mısır kültürünün temel taşlarından biriydi.', NULL, 'Antik Mısır'),
(4, 'Nil Nehri ve Tarım', 'Nil Nehri, Antik Mısır\'ın yaşam kaynağıydı. Düzenli taşkınlar sayesinde verimli topraklar oluşur ve tarım gelişirdi. Bu sayede Mısır, güçlü bir ekonomi ve büyük şehirler kurabildi.', NULL, 'Antik Mısır'),
(5, 'Roma Hukuku ve Cumhuriyet', 'Roma Cumhuriyeti, halkın temsil edildiği bir yönetim biçimiyle başladı. Roma hukuku, günümüz hukuk sistemlerinin temelini oluşturdu ve adalet kavramını şekillendirdi.', NULL, 'Roma İmparatorluğu'),
(6, 'Kolezyum ve Gladyatör Dövüşleri', 'Roma İmparatorluğu döneminde Kolezyum, halkın eğlence merkeziydi. Gladyatörler, arenada ölümüne savaşarak Roma halkına heyecan dolu gösteriler sundu.', NULL, 'Roma İmparatorluğu'),
(7, 'Osmanlı’nın Yükselişi ve Fetihler', 'Osmanlı İmparatorluğu, 1299 yılında Osman Bey tarafından kuruldu. İstanbul’un fethi (1453), Osmanlı’nın dünya sahnesindeki gücünü pekiştirdi ve imparatorluğun altın çağını başlattı.', NULL, 'Osmanlı Devleti'),
(8, 'Osmanlı Kültürü ve Sanatı', 'Osmanlı, mimari, edebiyat ve müzik alanında büyük gelişmeler kaydetti. Süleymaniye Camii gibi eserler, Osmanlı’nın sanatsal ve kültürel mirasını günümüze taşıyor.', NULL, 'Osmanlı Devleti'),
(10, 'Roma’da Günlük Yaşam ve Eğlence', 'Roma halkı için banyolar, arenalar ve tiyatrolar büyük eğlence kaynaklarıydı. Kolezyum’da gladyatör dövüşleri, Roma’nın sosyal hayatının merkezindeydi.', NULL, 'Roma İmparatorluğu'),
(11, 'Osmanlı’da Denizcilik ve Güçlü Donanma', 'Osmanlı, Akdeniz’de üstünlüğü sağlayarak deniz gücünü artırdı. Barbaros Hayreddin gibi kaptanlar, Osmanlı donanmasını zirveye taşıdı.', NULL, 'Osmanlı Devleti'),
(12, 'Osmanlı’da Eğitim ve Medreseler', 'Osmanlı medreseleri, matematik, astronomi ve İslam hukuku alanlarında eğitim vererek bilim insanları yetiştirdi. Bu eğitim sistemi, Osmanlı toplumunun temel taşlarından biriydi.', NULL, 'Osmanlı Devleti'),
(13, 'Antik Mısır’da Tıp ve Şifa Teknikleri', 'Antik Mısır\'da doktorlar bitkisel ilaçlar ve cerrahi tekniklerle hastalıkları tedavi ediyordu. Mumyalanmış bedenler, tıp bilgisinin gelişmişliğini gösteriyor.', NULL, 'Antik Mısır'),
(14, 'Mısır’ın İkonik Tanrıçaları: İsis ve Hathor', 'İsis, annelik ve sihirle ilişkilendirilen güçlü bir tanrıçaydı. Hathor ise müzik ve dansın koruyucusuydu—Mısır mitolojisinin vazgeçilmez figürleri!', NULL, 'Antik Mısır');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `iletisim`
--

CREATE TABLE `iletisim` (
  `id` int(11) NOT NULL,
  `ad` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mesaj` text,
  `tarih` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `soyad` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Tablo döküm verisi `iletisim`
--

INSERT INTO `iletisim` (`id`, `ad`, `email`, `mesaj`, `tarih`, `soyad`) VALUES
(1, 'Büşra', 'busramestan1021@gmail.com', 'deneme mesajı', '2025-05-10 16:08:51', 'Mestan'),
(2, 'Büşra', 'busramestan1021@gmail.com', 'deneme', '2025-05-10 16:11:13', 'Mestan'),
(3, 'Büşra', 'busramestan1616@gmail.com', 'mesaj', '2025-05-10 16:13:20', 'aaaaaa'),
(5, 'yıldız', 'yildiz@gmail.com', 'güzel', '2025-05-14 12:28:04', 'karay'),
(6, 'deniz', 'yanardeniz@gmail.com', 'süper', '2025-05-14 12:28:27', 'yanar'),
(7, 'zülfikar', 'yilmazz@gmail.com', 'başarılar', '2025-05-14 12:28:51', 'yılmaz'),
(8, 'murat', 'murat@gmail.com', 'güzell', '2025-05-14 12:29:30', 'kara'),
(9, 'ahmet', 'ahmet_sayar@gmail.com', 'güzel olmuş', '2025-05-14 12:29:58', 'sayar'),
(10, 'ali', 'alidemir@gmail.com', 'mesaj', '2025-05-14 12:30:43', 'demir'),
(11, 'şimal', 'simL@mail.com', 'mükemmell', '2025-05-23 08:14:49', 'akbulut');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `ad` varchar(100) DEFAULT NULL,
  `soyad` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `sifre` varchar(255) DEFAULT NULL,
  `kayit_tarihi` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `kullanici_adi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `ad`, `soyad`, `email`, `sifre`, `kayit_tarihi`, `kullanici_adi`) VALUES
(1, 'Büşra', 'Mestan', 'busramestan1021@gmail.com', '$2y$10$htzVFXoseXF/CmWTFrxQNu1eup4yUiMxgyyWsS4KUi07.zMLhsVAq', '2025-05-10 18:40:40', 'busra_mestan'),
(3, 'yonetici', 'yonetici', 'yonetici@gmail.com', '$2y$10$tpDcihfa8lh5xSvjYworqeP1Fli.bszzam8Kbpcr.1D1g.V4J2o1.', '2025-05-10 19:20:54', 'yonetici'),
(4, 'ayşe', 'kaya', 'aysekayaa@gmail.com', '$2y$10$lM0Fx7U1HCZIGg5Z1RG6GOM14IbX.9SvzxIkmXfnJNFWVdq4zsfiS', '2025-05-10 19:22:34', 'ayse_kaya'),
(6, 'Neslihan', 'Güler', 'neslihanguler@gmail.com', '$2y$10$7YEy5bIqkVvuO1B5M64fvOIz0JRm.dGJzTsGGlJq.J8zlMbJB5zNG', '2025-05-10 19:49:30', 'neslihan_güler'),
(7, 'ali', 'demir', 'alidemir@gmail.com', '$2y$10$z5FD/kI4Po9iFdZ3jCtOKOogKZeaqRgxJsWrLrDlzuT3pWM7nDDgq', '2025-05-13 18:06:10', 'a_demir'),
(8, 'ahmet', 'sayar', 'ahmet_sayar@gmail.com', '$2y$10$5M1CGbkxWFbzBtDWL5aOi.dIxZ0/SYMfkh7kqXsvEvRXP48O9kd6K', '2025-05-14 08:38:30', 'ahmet.syr'),
(11, 'murat', 'kara', 'murat@gmail.com', '$2y$10$5AhrU3I0Fao2pH4HNUQNv.Hp1723TSrDCYCLfAyvYTnbgu32AY4i2', '2025-05-14 12:08:17', 'm_kara'),
(12, 'zülfikar', 'yılmaz', 'yilmazz@gmail.com', '$2y$10$83FTb1tlUeddJquHb/KWzOPOp/7bdHa4btjpEsZ.jxi0hr6F9Rfq.', '2025-05-14 12:09:11', 'z_yılmaz'),
(13, 'yıldız', 'karay', 'yildiz@gmail.com', '$2y$10$wywxxOspdD1YkHrk.zGJDukKZh79lNeCP9c.7B6Tx8nmioarhw8EG', '2025-05-14 12:10:18', 'yildizzzz'),
(14, 'deniz', 'yanar', 'yanardeniz@gmail.com', '$2y$10$N8ANwkKTvhB4cebrYlNVjuaR3z1CIw2O0m.enNp4DN0J1spaf/qgu', '2025-05-14 12:10:56', 'deniz_yy'),
(15, 'şimal', 'akbulut', 'simL@gmail.com', '$2y$10$vcLJBjHqJ4cjmojuahvyaOQveWC6uog8Eo8c8sWyU6ltbNsMRvcbq', '2025-05-23 08:18:37', 'şimalakblt');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `medeniyetler`
--

CREATE TABLE `medeniyetler` (
  `id` int(11) NOT NULL,
  `isim` varchar(255) NOT NULL,
  `kurulus_yili` int(11) DEFAULT NULL,
  `aciklama` text,
  `bulundugu_bolge` varchar(255) DEFAULT NULL,
  `resim` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Tablo döküm verisi `medeniyetler`
--

INSERT INTO `medeniyetler` (`id`, `isim`, `kurulus_yili`, `aciklama`, `bulundugu_bolge`, `resim`) VALUES
(1, 'Antik Mısır', -3000, '📜 Antik Mısır’ın Kuruluşu ve Önemli Gelişmeleri\r\nAntik Mısır, dünya tarihinin en eski ve en etkileyici medeniyetlerinden biri olarak kabul edilir. MÖ 3100 civarında, Yukarı ve Aşağı Mısır’ın birleşmesiyle kurulan bu büyük uygarlık, firavunlar tarafından yönetilen merkezi bir krallık haline gelmiştir. İlk firavun Narmer, iki bölgeyi birleştirerek Memfis’i başkent olarak ilan etmiş ve güçlü bir yönetim yapısı oluşturmuştur. Bu birleşme, Mısır’ı binlerce yıl boyunca sürecek olan krallık dönemlerine taşımıştır.\r\nMısır uygarlığı, Nil Nehri’nin verimli toprakları sayesinde gelişmiş tarım sistemleri kurarak büyük bir ekonomik güç haline gelmiştir. Mısır halkı, sulama tekniklerini geliştirerek tarımı düzenli bir şekilde yapmaya başlamış ve bu da nüfusun artmasını sağlamıştır. Mısır’ın sosyal ve siyasi yapısı, firavunun tanrısal bir figür olarak kabul edilmesiyle şekillenmiş ve din, günlük yaşamın merkezinde yer almıştır.                                                                                                       \r\n🏺 Önemli Gelişmeler ve Kültürel Miras\r\nAntik Mısırlılar, tarihin en büyük mühendislik harikalarından biri olan piramitleri inşa etmiştir. MÖ 2600-2500 yıllarında yapılan Keops, Kefren ve Mikerinos piramitleri, firavunların ölümden sonraki yaşama hazırlıkları olarak tasarlanmıştır. Bu yapılar, taş işçiliği ve matematik bilgisinin ileri seviyelerde olduğunu gösteren kanıtlar arasında yer almaktadır.\r\nHiyeroglif yazısı, MÖ 3400-3200 yıllarında geliştirilen ve taş tabletler üzerine kazınarak kullanılan bir yazı sistemidir. Mısırlılar, karmaşık sembollerle duvarlara yazılar yazmış ve önemli olayları kayıt altına almıştır. Rosetta Taşı’nın keşfi sayesinde bu yazılar çözümlenmiş ve Mısır’ın tarihi daha net bir şekilde anlaşılmıştır.\r\nAntik Mısır’ın Yeni Krallık Dönemi (MÖ 1550-1069), uygarlığın en parlak dönemlerinden biri olmuştur. II. Ramses gibi güçlü firavunlar, geniş fetihler yaparak Mısır’ın sınırlarını genişletmiş ve tapınaklar inşa ettirmiştir. Luksor Tapınağı ve Karnak Tapınağı, bu dönemin en etkileyici yapıları arasında yer almaktadır.\r\nMısır uygarlığında mumyalama ve ölü kültürü büyük bir önem taşımıştır. Mısırlılar, ölen kişilerin bedenlerini özenle koruyarak ahiret hayatına hazırlamışlardır. Ölüler Kitabı, bu süreçte kullanılan dini metinlerden biridir ve ölümden sonraki yaşamın nasıl olması gerektiğini anlatmaktadır.\r\nAntik Mısır, MÖ 30’da Kleopatra’nın ölümüyle Roma İmparatorluğu’nun bir parçası olmuştur. Ancak bu büyük medeniyetin kültürel mirası, günümüze kadar ulaşmış ve insanlığın tarihine büyük katkılarda bulunmuştur.\r\n', 'Afrika', 'images/kleo.png'),
(2, 'Roma İmparatorluğu', -27, '\r\nRoma İmparatorluğu, MÖ 27 yılında Augustus tarafından kurulan ve Batı medeniyetinin en büyük siyasi ve kültürel güçlerinden biri haline gelen bir imparatorluktur. Roma, başlangıçta bir şehir devleti olarak ortaya çıkmış, ardından Roma Cumhuriyeti döneminde genişleyerek Akdeniz çevresinde büyük bir hakimiyet kurmuştur. Ancak Cumhuriyet’in son dönemlerinde iç savaşlar ve siyasi çalkantılar yaşanmış, bu süreç sonunda Augustus’un iktidara gelmesiyle Roma İmparatorluğu resmen kurulmuştur.\r\nİmparatorluk, Pax Romana (Roma Barışı) olarak bilinen yaklaşık 200 yıllık bir istikrar dönemi yaşamış ve bu süreçte hukuk, mimari, mühendislik ve sanat alanlarında büyük ilerlemeler kaydetmiştir. Roma Hukuku, modern hukuk sistemlerinin temelini oluşturmuş, Kolezyum ve Pantheon gibi yapılar Roma’nın mühendislik gücünü göstermiştir. Ayrıca, Roma yolları sayesinde ticaret ve askeri hareketlilik büyük ölçüde kolaylaşmıştır.\r\nRoma İmparatorluğu, MS 395 yılında Doğu ve Batı Roma olarak ikiye ayrılmış, Batı Roma MS 476’da Germen kabilelerinin saldırılarıyla yıkılmıştır. Doğu Roma ise Bizans İmparatorluğu olarak varlığını 1453’e kadar sürdürmüştür. Roma’nın mirası, hukuk sistemleri, mimari yapıları ve kültürel etkileriyle günümüzde hâlâ büyük bir önem taşımaktadır.\r\n\r\n', 'Avrupa', 'images/roma3.jpg'),
(3, 'Osmanlı Devleti', 1299, ' \r\n\r\nOsmanlı Devleti, 1299 yılında Osman Gazi tarafından Söğüt ve Domaniç bölgelerinde kurulan ve 600 yıldan fazla hüküm süren büyük bir imparatorluktur. Türk ve İslam kültürünü birleştirerek geniş bir coğrafyada etkili olmuş, Avrupa, Asya ve Afrika kıtalarına yayılmıştır.\r\n‼️ Osmanlı’nın Kuruluşu\r\nOsmanlı Beyliği, Oğuzların Kayı Boyu’na mensup Osman Gazi tarafından kurulmuştur. Başlangıçta küçük bir beylik olan Osmanlı, Bizans sınırında fetihler yaparak büyümüş ve kısa sürede güçlü bir devlet haline gelmiştir. 1302’de Koyunhisar Savaşı kazanılarak Bizans’a karşı ilk büyük zafer elde edilmiştir.\r\nOrhan Gazi döneminde Bursa fethedilmiş ve Osmanlı’nın ilk başkenti olmuştur. Rumeli’ye geçiş süreci başlamış, Osmanlı Devleti Balkanlar’da genişlemeye başlamıştır. 1362’de Edirne fethedilmiş ve başkent olmuştur.\r\n‼️ Önemli Gelişmeler\r\n✅ Yeniçeri Ocağı’nın Kurulması (1362) → Osmanlı’nın askeri gücünü artıran profesyonel ordu sistemi.\r\n✅ İstanbul’un Fethi (1453) → II. Mehmet (Fatih Sultan Mehmet) tarafından Bizans’ın başkenti fethedildi, Osmanlı İmparatorluğu’nun yükseliş dönemi başladı.\r\n✅ Kanuni Sultan Süleyman Dönemi (1520-1566) → Osmanlı, en geniş sınırlarına ulaştı ve hukuk, sanat, mimari alanlarında büyük gelişmeler yaşandı.\r\n✅ Tanzimat Fermanı (1839) → Osmanlı’da modernleşme sürecini başlatan reform hareketleri.\r\n✅ I. Dünya Savaşı ve Osmanlı’nın Sonu (1914-1922) → Osmanlı, savaşın ardından parçalandı ve 1923’te Türkiye Cumhuriyeti kuruldu.\r\n Osmanlı Devleti, tarih boyunca büyük fetihler yapmış, kültürel ve bilimsel gelişmelere öncülük etmiş ve dünya tarihine yön vermiştir!\r\n\r\n', 'Avrupa, Asya, Afrika', 'images/osmanli1.jpg'),
(4, 'İskitler', -8, ' \r\n\r\nİskitler, MÖ 8. yüzyıl ile MS 3. yüzyıl arasında Avrupa nın doğusu ve Orta Asya da yaşamış göçebe savaşçı bir halk olarak bilinir. İlk Orta Asya bozkır imparatorluğu olarak kabul edilen İskitler, özellikle atlı savaş teknikleri ve metal işlemeciliği ile öne çıkmıştır.\r\n📜 İskitler’in Kuruluşu ve Tarihsel Gelişimi\r\nİskitler, Kimmerler’in yerini alarak Pontik Bozkırları’nda baskın güç haline gelmiştir. MÖ 7. yüzyılda Karadeniz’in kuzeyinden Tuna Nehri’ne kadar geniş bir bölgeyi kontrol etmişlerdir. İskitler’in kökeni hakkında farklı görüşler olsa da, bazı kaynaklar onları Türk kökenli bir halk olarak tanımlar.\r\nİskitler, Medler, Persler ve Asurlular ile uzun yıllar savaşmış, özellikle Pers hükümdarı Kirus ile yapılan mücadeleler tarih boyunca önemli olaylar arasında yer almıştır. İskit Kraliçesi Tomris, Pers Kralı Darius’a karşı verdiği mücadele ile ün kazanmıştır.\r\n🏺 Kültürel ve Askeri Özellikler\r\n✅ Atlı savaşçılar → İskitler, at üzerinde ok ve yay kullanarak savaşan ilk topluluklardan biridir.\r\n✅ Metal işlemeciliği → Kendilerine özgü altın süs eşyaları ve silahlar üretmişlerdir.\r\n✅ Göçebe yaşam → Çadırlarda yaşamış, koyun, sığır ve at yetiştiriciliği yapmışlardır.\r\n✅ Ticaret ağı → Yunanistan, İran, Hindistan ve Çin arasında ticaret yaparak İpek Yolu’nda önemli bir rol oynamışlardır.\r\n✅ Sanat ve mezar kültürü → Anıt mezarlar ve taşınabilir süs eşyaları ile kendilerine özgü bir sanat tarzı geliştirmişlerdir.\r\n  İskitler, savaşçı kimlikleri ve kültürel miraslarıyla tarih boyunca büyük bir etki yaratmışlardır!\r\n\r\n', 'Avrasya', '');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `icerikler`
--
ALTER TABLE `icerikler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `iletisim`
--
ALTER TABLE `iletisim`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kullanici_adi` (`kullanici_adi`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Tablo için indeksler `medeniyetler`
--
ALTER TABLE `medeniyetler`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `icerikler`
--
ALTER TABLE `icerikler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Tablo için AUTO_INCREMENT değeri `iletisim`
--
ALTER TABLE `iletisim`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Tablo için AUTO_INCREMENT değeri `medeniyetler`
--
ALTER TABLE `medeniyetler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
