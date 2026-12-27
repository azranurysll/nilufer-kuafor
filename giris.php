<?php
session_start();
require 'baglan.php';

$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eposta = trim($_POST['eposta'] ?? '');
    $sifre = $_POST['sifre'] ?? '';

    if ($eposta === '' || $sifre === '') {
        $hata = 'Lütfen e-posta ve şifrenizi girin.';
    } else {
        $sorgu = $pdo->prepare("SELECT id, ad, sifre_hash FROM uyeler WHERE eposta = ?");
        $sorgu->execute([$eposta]);
        $uye = $sorgu->fetch(PDO::FETCH_ASSOC);

        if ($uye && password_verify($sifre, $uye['sifre_hash'])) {
            session_regenerate_id(true);
            $_SESSION['uye_id'] = $uye['id'];
            $_SESSION['uye_ad'] = $uye['ad'];
            header('Location: index.php');
            exit;
        } else {
            $hata = 'E-posta veya şifre hatalı.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Nilüfer Kuaför</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-kutusu { max-width: 420px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .form-kutusu h2 { margin-bottom: 20px; text-align: center; }
        .form-alan { margin-bottom: 16px; }
        .form-alan label { display: block; margin-bottom: 6px; font-weight: bold; }
        .form-alan input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 16px; box-sizing: border-box; }
        .form-kutusu button { width: 100%; padding: 12px; border: none; border-radius: 8px; background: #17284D; color: #fff; font-size: 16px; cursor: pointer; }
        .mesaj-hata { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .form-alt-link { text-align: center; margin-top: 16px; font-size: 14px; }
    </style>
</head>
<body>

<header>
    <div class="logo">NİLÜFER KUAFÖR</div>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="randevu.php">Online Randevu</a>
        <a href="kayit.php">Kayıt Ol</a>
    </nav>
</header>

<main>
    <div class="form-kutusu">
        <h2>Giriş Yap</h2>

        <?php if ($hata): ?>
            <div class="mesaj-hata"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <form method="POST" action="giris.php">
            <div class="form-alan">
                <label for="eposta">E-posta</label>
                <input type="email" id="eposta" name="eposta" required>
            </div>
            <div class="form-alan">
                <label for="sifre">Şifre</label>
                <input type="password" id="sifre" name="sifre" required>
            </div>
            <button type="submit">Giriş Yap</button>
        </form>

        <p class="form-alt-link">Hesabınız yok mu? <a href="kayit.php">Kayıt Ol</a></p>
    </div>
</main>

</body>
</html>