<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Randevu | Nilüfer Kuaför</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">NİLÜFER KUAFÖR</div>

    <nav>
        <a href="index.php">Ana Sayfa</a>
    </nav>
</header>

<main>
    <section class="appointment">
    <h2>Online Randevu</h2>
    <p>Size uygun hizmeti ve randevu zamanını seçin.</p>

    <form action="" method="POST">

        <label>Ad Soyad</label>
        <input type="text" name="ad" placeholder="Adınızı ve soyadınızı girin" required>

        <label>Telefon</label>
        <input type="tel" name="telefon" placeholder="Telefon numaranızı girin" required>

        <label>Hizmet Seçin</label>
        <select name="hizmet" required>
            <option value="">Hizmet seçiniz</option>
            <option value="Saç Kesimi">Saç Kesimi</option>
            <option value="Saç Boyama">Saç Boyama</option>
            <option value="Fön ve Şekillendirme">Fön ve Şekillendirme</option>
        </select>

        <label>Çalışan Seçin</label>
        <select name="calisan" required>
            <option value="">Çalışan seçiniz</option>
            <option value="Çalışan 1">Çalışan 1</option>
            <option value="Çalışan 2">Çalışan 2</option>
            <option value="Çalışan 3">Çalışan 3</option>
        </select>

        <label>Randevu Tarihi</label>
        <input type="date" name="tarih" required>

        <label>Randevu Saati</label>
        <select name="saat" required>
            <option value="">Saat seçiniz</option>
            <option value="09:00">09:00</option>
            <option value="10:00">10:00</option>
            <option value="11:00">11:00</option>
            <option value="12:00">12:00</option>
            <option value="13:00">13:00</option>
            <option value="14:00">14:00</option>
            <option value="15:00">15:00</option>
            <option value="16:00">16:00</option>
            <option value="17:00">17:00</option>
        </select>

        <button type="submit" class="button">Randevu Oluştur</button>

    </form>
</section>
</main>

</body>
</html>