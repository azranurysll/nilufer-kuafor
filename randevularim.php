<?php
session_start();
require_once 'baglan.php';

// Giriş kontrolü
if (!isset($_SESSION['uye_id'])) {
    header("Location: giris.php");
    exit;
}

// Sadece giriş yapan üyenin randevularını getir
$uye_id = $_SESSION['uye_id'];

$sorgu = $pdo->prepare("
    SELECT 
        r.id,
        r.hizmet,
        r.tarih,
        r.saat,
        c.ad AS calisan_ad
    FROM randevular r
    INNER JOIN calisanlar c ON r.calisan_id = c.id
    WHERE r.uye_id = ?
    ORDER BY r.tarih DESC, r.saat DESC
");

$sorgu->execute([$uye_id]);
$randevular = $sorgu->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Randevularım | Nilüfer Kuaför</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">NİLÜFER KUAFÖR</div>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="randevu.php">Randevu Al</a>
    </nav>
</header>

<main>
    <section class="appointment">
        <h2>Randevularım</h2>

        <?php if (count($randevular) > 0): ?>
     <table>
    <thead>
        <tr>
            <th>Hizmet</th>
            <th>Çalışan</th>
            <th>Tarih</th>
            <th>Saat</th>
            <th>İşlem</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($randevular as $randevu): ?>
            <tr>
                <td><?= htmlspecialchars($randevu['hizmet']) ?></td>
                <td><?= htmlspecialchars($randevu['calisan_ad']) ?></td>
                <td><?= htmlspecialchars($randevu['tarih']) ?></td>
                <td><?= htmlspecialchars($randevu['saat']) ?></td>

                <td>
                    <form action="randevu_iptal.php" method="POST"
                          onsubmit="return confirm('Randevuyu iptal etmek istiyor musunuz?');">

                        <input type="hidden" name="randevu_id"
                               value="<?= $randevu['id'] ?>">

                        <button type="submit">İptal Et</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>      
        <?php else: ?>
            <p>Henüz randevunuz bulunmuyor.</p>
        <?php endif; ?>

    </section>
</main>

</body>
</html>