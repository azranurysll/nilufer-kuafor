<?php
session_start();
require_once 'baglan.php';

// Giriş kontrolü
if (!isset($_SESSION['uye_id'])) {
    header("Location: giris.php");
    exit;
}

$randevu_id = $_POST['randevu_id'] ?? '';

if (!filter_var($randevu_id, FILTER_VALIDATE_INT)) {
    die("Geçersiz randevu numarası.");
}

$uye_id = $_SESSION['uye_id'];
$rol = $_SESSION['uye_rol'] ?? 'uye';

if ($rol === 'admin') {

    // Yönetici istediği randevuyu iptal edebilir
    $sil = $pdo->prepare(
        "DELETE FROM randevular WHERE id = ?"
    );
    $sil->execute([$randevu_id]);

} else {

    // Üye yalnızca kendi randevusunu iptal edebilir
    $sil = $pdo->prepare(
        "DELETE FROM randevular WHERE id = ? AND uye_id = ?"
    );
    $sil->execute([$randevu_id, $uye_id]);
}

$onceki_sayfa = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: " . $onceki_sayfa);
exit;
?>