<?php
session_start();
require 'baglan.php';

$hata = '';
$basari = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad = trim($_POST['ad'] ?? '');
    $eposta = trim($_POST['eposta'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $sifre = $_POST['sifre'] ?? '';

    if ($ad === '' || $eposta === '' || $telefon === '' || $sifre === '') {
        $hata = 'Lütfen tüm alanları doldurun.';
    } elseif (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
        $hata = 'Lütfen geçerli bir e-posta adresi girin.';
    } elseif (strlen($sifre) < 6) {
        $hata = 'Şifreniz en az 6 karakter olmalıdır.';
    } else {
        $kontrol = $pdo->prepare("SELECT id FROM uyeler WHERE eposta = ?");
        $kontrol->execute([$eposta]);

        if ($kontrol->fetch()) {
            $hata = 'Bu e-posta adresi zaten kayıtlı.';
        } else {
            $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);
            $ekle = $pdo->prepare(
                "INSERT INTO uyeler (ad, eposta, sifre_hash, telefon) VALUES (?, ?, ?, ?)"
            );
            $ekle->execute([$ad, $eposta, $sifre_hash, $telefon]);
            $basari = 'Kaydınız oluşturuldu! Şimdi giriş yapabilirsiniz.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Nilüfer Kuaför</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-kutusu { max-width: 420px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .form-kutusu h2 { margin-bottom: 20px; text-align: center; }
        .form-alan { margin-bottom: 16px; }
        .form-alan label { display: block; margin-bottom: 6px; font-weight: bold; }
        .form-alan input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 16px; box-sizing: border-box; }
        .form-kutusu button { width: 100%; padding: 12px; border: none; border-radius: 8px; background: #17284D; color: #fff; font-size: 16px; cursor: pointer; }
        .mesaj-hata { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .mesaj-basari { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .form-alt-link { text-align: center; margin-top: 16px; font-size: 14px; }
    </style>
</head>
<body>

<header>
    <div class="logo">NİLÜFER KUAFÖR</div>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="randevu.php">Online Randevu</a>
        <a href="giris.php">Giriş Yap</a>
    </nav>
</header>

<main>
    <div class="form-kutusu">
        <h2>Kayıt Ol</h2>

        <?php if ($hata): ?>
            <div class="mesaj-hata"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <?php if ($basari): ?>
            <div class="mesaj-basari">
                <?= htmlspecialchars($basari) ?>
                <a href="giris.php">Giriş sayfasına git</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="kayit.php">
            <div class="form-alan">
                <label for="ad">Ad Soyad</label>
                <input type="text" id="ad" name="ad" required>
            </div>
            <div class="form-alan">
                <label for="eposta">E-posta</label>
                <input type="email" id="eposta" name="eposta" required>
            </div>
            <div class="form-alan">
                <label for="telefon">Telefon</label>
                <input type="tel" id="telefon" name="telefon" placeholder="05xx xxx xx xx" required>
            </div>
            <div class="form-alan">
                <label for="sifre">Şifre (en az 6 karakter)</label>
                <input type="password" id="sifre" name="sifre" minlength="6" required>
            </div>
            <button type="submit">Kayıt Ol</button>
        </form>

        <p class="form-alt-link">Zaten üye misiniz? <a href="giris.php">Giriş Yap</a></p>
    </div>
</main>

</body>
</html>