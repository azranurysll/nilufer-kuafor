<?php session_start(); ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilüfer Kuaför</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">NİLÜFER KUAFÖR</div>

   <nav>
        <a href="#anasayfa">Ana Sayfa</a>
        <a href="#hizmetler">Hizmetlerimiz</a>
        <a href="#hakkimizda">Hakkımızda</a>
        <a href="#iletisim">İletişim</a>
        <?php if (isset($_SESSION['uye_id'])): ?>
    <a href="randevularim.php">Randevularım</a>
            <a href="cikis.php">Çıkış Yap (<?= htmlspecialchars($_SESSION['uye_ad']) ?>)</a>
        <?php else: ?>
            <a href="giris.php">Giriş Yap</a>
            <a href="kayit.php">Kayıt Ol</a>
        <?php endif; ?>
    </nav>
</header>

<main>

    <div class="hero" id="anasayfa">
        <h1>Tarzınızı Yenileyin</h1>
        <p>Kadın ve erkek kuaför hizmetlerinde profesyonel dokunuş.</p>
        <a href="#hizmetler" class="button">Hizmetlerimizi Keşfedin</a>
        <a href="randevu.php" class="button">Online Randevu Al</a>
    </div>

    <section id="hizmetler">
        <h2>Hizmetlerimiz</h2>

        <div class="services">

            <div class="service-card">
                <h3>Saç Kesimi</h3>
                <p>Tarzınıza uygun profesyonel saç kesimi.</p>
            </div>

            <div class="service-card">
                <h3>Saç Boyama</h3>
                <p>Saçınıza uygun renk ve bakım uygulamaları.</p>
            </div>

            <div class="service-card">
                <h3>Fön ve Şekillendirme</h3>
                <p>Günlük ve özel günler için saç şekillendirme.</p>
            </div>

        </div>
    </section>

    <section id="hakkimizda" class="about">
    <h2>Hakkımızda</h2>

    <p>
        Nilüfer Kuaför olarak kadın ve erkek müşterilerimize
        kaliteli, güvenilir ve profesyonel kuaför hizmetleri sunuyoruz.
        Deneyimli ekibimizle her müşterimizin ihtiyaçlarına uygun
        çözümler üretiyor, memnuniyeti ön planda tutuyoruz.
    </p>
    </section>

</main>

<footer id="iletisim">
    <h2>İletişim</h2>
    <p>Randevu ve hizmetlerimiz hakkında bilgi almak için bizimle iletişime geçebilirsiniz.</p>
    <a href="randevu.php" class="button">Randevu Oluştur</a>
    <p style="margin-top: 14px;"><a href="admin.php" style="color: #cbd5e1; font-size: 13px;">Yönetici Paneli</a></p>
    <p class="copyright">© 2026 Nilüfer Kuaför. Tüm hakları saklıdır.</p>
</footer>

</body>
</html>
