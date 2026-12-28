<?php
session_start();
require 'baglan.php';

$hata = '';
$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_giris'])) {
    $eposta = trim($_POST['eposta'] ?? '');
    $sifre = $_POST['sifre'] ?? '';

    if ($eposta === '' || $sifre === '') {
        $hata = 'Lütfen e-posta ve şifrenizi girin.';
    } else {
        $stmt = $pdo->prepare('SELECT id, ad, eposta, sifre_hash, rol FROM uyeler WHERE eposta = ? LIMIT 1');
        $stmt->execute([$eposta]);
        $kullanici = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($kullanici && password_verify($sifre, $kullanici['sifre_hash'])) {
            if ($kullanici['rol'] === 'admin') {
                session_regenerate_id(true);
                $_SESSION['uye_id'] = $kullanici['id'];
                $_SESSION['uye_ad'] = $kullanici['ad'];
                $_SESSION['uye_rol'] = $kullanici['rol'];
                header('Location: admin.php');
                exit;
            } else {
                $hata = 'Bu hesap yönetici yetkisine sahip değil.';
            }
        } else {
            $hata = 'E-posta veya şifre hatalı.';
        }
    }
}

$yetkiliMi = false;
if (!empty($_SESSION['uye_id'])) {
    $stmt = $pdo->prepare('SELECT id, ad, rol FROM uyeler WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['uye_id']]);
    $aktifUye = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($aktifUye && $aktifUye['rol'] === 'admin') {
        $yetkiliMi = true;
        $_SESSION['uye_ad'] = $aktifUye['ad'];
        $_SESSION['uye_rol'] = $aktifUye['rol'];
    }
}

if ($yetkiliMi && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sil_id'])) {
    $silId = (int) $_POST['sil_id'];
    $stmt = $pdo->prepare('DELETE FROM randevular WHERE id = ?');
    $stmt->execute([$silId]);
    header('Location: admin.php?iptal=1');
    exit;
}

if (isset($_GET['iptal'])) {
    $mesaj = 'Randevu başarıyla iptal edildi.';
}

$bugun = date('Y-m-d');
$randevular = [];

if ($yetkiliMi) {
    $sql = "SELECT r.id, r.tarih, r.saat, r.hizmet, u.ad AS uye_ad, u.telefon AS uye_telefon, c.ad AS calisan_ad
            FROM randevular r
            INNER JOIN uyeler u ON u.id = r.uye_id
            INNER JOIN calisanlar c ON c.id = r.calisan_id
            WHERE r.tarih = ?
            ORDER BY r.saat ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$bugun]);
    $randevular = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Paneli - Nilüfer Kuaför</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-kutusu { max-width: 420px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .panel-kutusu { max-width: 960px; margin: 40px auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .form-kutusu h2, .panel-kutusu h2 { margin-bottom: 16px; }
        .form-alan { margin-bottom: 16px; }
        .form-alan label { display: block; margin-bottom: 6px; font-weight: bold; }
        .form-alan input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 16px; box-sizing: border-box; }
        .btn-lacivert { padding: 12px 18px; border: none; border-radius: 8px; background: #17284D; color: #fff; font-size: 15px; cursor: pointer; }
        .btn-iptal { padding: 8px 12px; border: none; border-radius: 8px; background: #991b1b; color: #fff; font-size: 14px; cursor: pointer; }
        .mesaj-hata { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .mesaj-tamam { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .panel-tablo { width: 100%; border-collapse: collapse; margin-top: 16px; }
        .panel-tablo th, .panel-tablo td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .panel-tablo th { background: #f8fafc; }
    </style>
</head>
<body>

<header>
    <div class="logo">NİLÜFER KUAFÖR</div>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="randevu.php">Online Randevu</a>
        <?php if (isset($_SESSION['uye_id'])): ?>
            <a href="cikis.php">Çıkış Yap (<?= htmlspecialchars($_SESSION['uye_ad']) ?>)</a>
        <?php else: ?>
            <a href="giris.php">Giriş Yap</a>
            <a href="kayit.php">Kayıt Ol</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <?php if (!$yetkiliMi): ?>
        <div class="form-kutusu">
            <h2>Yönetici Girişi</h2>
            <?php if ($hata): ?>
                <div class="mesaj-hata"><?= htmlspecialchars($hata) ?></div>
            <?php endif; ?>

            <form method="POST" action="admin.php">
                <div class="form-alan">
                    <label for="eposta">E-posta</label>
                    <input type="email" id="eposta" name="eposta" required>
                </div>
                <div class="form-alan">
                    <label for="sifre">Şifre</label>
                    <input type="password" id="sifre" name="sifre" required>
                </div>
                <button type="submit" name="admin_giris" class="btn-lacivert" style="width:100%;">Giriş Yap</button>
            </form>
        </div>
    <?php else: ?>
        <div class="panel-kutusu">
            <h2>Yönetici Paneli — <?= htmlspecialchars($bugun) ?></h2>
            <p>Hoş geldiniz, <strong><?= htmlspecialchars($_SESSION['uye_ad']) ?></strong>.</p>

            <?php if ($mesaj): ?>
                <div class="mesaj-tamam"><?= htmlspecialchars($mesaj) ?></div>
            <?php endif; ?>

            <?php if (!$randevular): ?>
                <p>Bugün için kayıtlı randevu bulunmuyor.</p>
            <?php else: ?>
                <table class="panel-tablo">
                    <thead>
                        <tr>
                            <th>Saat</th>
                            <th>Müşteri</th>
                            <th>Telefon</th>
                            <th>Çalışan</th>
                            <th>Hizmet</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($randevular as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars(substr($r['saat'], 0, 5)) ?></td>
                            <td><?= htmlspecialchars($r['uye_ad']) ?></td>
                            <td><?= htmlspecialchars($r['uye_telefon'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($r['calisan_ad']) ?></td>
                            <td><?= htmlspecialchars($r['hizmet']) ?></td>
                            <td>
                                <form method="POST" action="admin.php" onsubmit="return confirm('Bu randevuyu iptal etmek istiyor musunuz?');">
                                    <input type="hidden" name="sil_id" value="<?= (int)$r['id'] ?>">
                                    <button type="submit" class="btn-iptal">İptal Et</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
