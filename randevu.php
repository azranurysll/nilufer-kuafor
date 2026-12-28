<?php
session_start();
require_once 'baglan.php';

// Giriş kontrolü
if (!isset($_SESSION['uye_id'])) {
    header("Location: giris.php");
    exit;
}

// Üye bilgilerini al
$uye_id = $_SESSION['uye_id'];

$sorgu = $pdo->prepare("SELECT ad, telefon FROM uyeler WHERE id = ?");
$sorgu->execute([$uye_id]);
$uye = $sorgu->fetch();

if (!$uye) {
    header("Location: giris.php");
    exit;
}

$uye_ad = $uye['ad'];
$uye_telefon = $uye['telefon'];

$calisanlar = $pdo->query(
    "SELECT id, ad FROM calisanlar ORDER BY id ASC"
)->fetchAll();

$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $hizmet = $_POST['hizmet'] ?? '';
    $calisan_id = $_POST['calisan'] ?? '';
    $tarih = $_POST['tarih'] ?? '';
    $saat = $_POST['saat'] ?? '';

    $gecerli = true;

    // Hizmet kontrolü
    $gecerli_hizmetler = [
        "Saç Kesimi",
        "Saç Boyama",
        "Fön ve Şekillendirme"
    ];

    if (!in_array($hizmet, $gecerli_hizmetler, true)) {
        $mesaj = "Lütfen geçerli bir hizmet seçin.";
        $gecerli = false;
    }

    // Çalışan kontrolü
    $calisan_kontrol = $pdo->prepare(
        "SELECT id FROM calisanlar WHERE id = ?"
    );
    $calisan_kontrol->execute([$calisan_id]);

    if (!$calisan_kontrol->fetch()) {
        $mesaj = "Lütfen geçerli bir çalışan seçin.";
        $gecerli = false;
    }

    // Tarih ve saat kontrolü
    $simdi = date('Y-m-d H:i');
    $randevu_zamani = $tarih . ' ' . $saat;

    if ($gecerli && $randevu_zamani <= $simdi) {
        $mesaj = "Geçmiş bir tarih veya saate randevu alamazsınız.";
        $gecerli = false;
    }

    if ($gecerli) {

        // Saat dolu mu?
        $kontrol = $pdo->prepare("
            SELECT id FROM randevular
            WHERE calisan_id = ? AND tarih = ? AND saat = ?
        ");

        $kontrol->execute([$calisan_id, $tarih, $saat]);

        if ($kontrol->fetch()) {
            $mesaj = "Bu saat dolu. Lütfen başka bir saat seçin.";
        } else {

            // Randevuyu kaydet
            $ekle = $pdo->prepare("
                INSERT INTO randevular
                (uye_id, calisan_id, tarih, saat, hizmet)
                VALUES (?, ?, ?, ?, ?)
            ");

            try {
                $ekle->execute([
                    $uye_id,
                    $calisan_id,
                    $tarih,
                    $saat,
                    $hizmet
                ]);

                $mesaj = "Randevunuz başarıyla oluşturuldu!";

            } catch (PDOException $e) {
                $mesaj = "Bu saat başka bir kullanıcı tarafından alınmış. Lütfen başka saat seçin.";
            }
        }
    }
}
?>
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
    <?php if ($mesaj != ""): ?>
    <p><?= htmlspecialchars($mesaj) ?></p>
<?php endif; ?>
    <p>Size uygun hizmeti ve randevu zamanını seçin.</p>

    <form action="" method="POST">

       <label>Ad Soyad</label>
<input type="text"
       value="<?= htmlspecialchars($uye_ad) ?>"
       readonly>

<label>Telefon</label>
<input type="tel"
       value="<?= htmlspecialchars($uye_telefon ?? '') ?>"
       readonly>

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

    <?php foreach ($calisanlar as $calisan): ?>
        <option value="<?= $calisan['id'] ?>">
            <?= htmlspecialchars($calisan['ad']) ?>
        </option>
    <?php endforeach; ?>

</select>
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
