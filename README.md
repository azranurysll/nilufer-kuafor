# Nilüfer Kuaför - Online Randevu Sistemi

**İnternet Programcılığı I** dersi kapsamında **Sığırcık Takımı** tarafından geliştirilen kadın-erkek kuaför online randevu ve personel takvimi web uygulaması.

## Özellikler
- Mobil uyumlu ana sayfa, hizmetler ve çalışan tanıtım bölümü
- Üye kayıt, giriş ve çıkış sistemi (`password_hash` / `password_verify` ve `$_SESSION`)
- Çalışan, hizmet, tarih ve saat seçerek online randevu alma
- Aynı çalışanın aynı tarih ve saatine çift randevu engeli (arayüzde + MySQL `UNIQUE(calisan_id, tarih, saat)`)
- Yönetici panelinden günlük randevuları listeleme ve iptal etme

## Kullanılan Teknolojiler
- HTML5, CSS3
- PHP (PDO)
- MySQL (XAMPP / phpMyAdmin)

## Ekip ve Görev Dağılımı
- **Özlem Yiğit:** Arayüz ve tasarım (`index.php`, `style.css`)
- **Azranur Uysalol:** Üyelik ve kullanıcı işlemleri (`kayit.php`, `giris.php`, `cikis.php`, `index.php` oturum menüsü)
- **Elif Berra Öz:** Randevu sistemi (`randevu.php`)
- **Müberra Aydın:** Veritabanı ve yönetici paneli (`baglan.php`, `admin.php`, SQL tabloları)

## Kurulum (Yerel)
1. Depoyu `C:\xampp\htdocs\nilufer-kuafor` klasörüne indirin.
2. XAMPP'ta Apache ve MySQL'i başlatın.
3. phpMyAdmin'de `nilufer_kuafor` veritabanını oluşturup `veritabani.sql` dosyasını içe aktarın.
4. `baglan.php` dosyasındaki host/port bilgilerini kendi XAMPP ayarınıza göre kontrol edin.
5. Tarayıcıdan `http://localhost/nilufer-kuafor/index.php` adresini açın.

## Kontrol Listesi
- [x] Depo herkese açık (Public)
- [x] Şifreler `password_hash` ile saklanıyor
- [x] Depoda gerçek şifre/gizli anahtar bulunmuyor
- [x] Anlamlı commit mesajları ve README mevcut
