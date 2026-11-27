# IT Destek ve Arıza Takip Sistemi (Helpdesk)

PHP (PDO), HTML/CSS ve MySQL ile geliştirilmiş; kullanıcıların donanım, ağ ve yazılım arıza talepleri açabildiği, teknisyenlerin ise talepleri listelendiği ekrandan durum (*Beklemede*, *İşlemde*, *Çözüldü*) ve çözüm notu ile yönetebildiği web tabanlı destek uygulaması.

## Özellikler

* **Rol Bazlı Oturum Yönetimi:** Standart kullanıcılar kendi açtıkları talepleri görüntüler; teknisyen rolündeki kullanıcılar tüm talepleri inceleyip güncelleyebilir.
* **Arıza Kaydı Oluşturma (`talep_ekle.php`):** Başlık, kategori (*Donanım*, *Ağ*, *Yazılım*), öncelik (*Düşük*, *Orta*, *Acil*) ve açıklama bilgileriyle yeni talep ekleme.
* **Durum ve Not Güncelleme (`durum_guncelle.php`):** Teknisyenlerin talebin durumunu değiştirmesi ve yapılan işleme ait çözüm notu kaydetmesi.
* **İlişkisel Veritabanı Yapısı:** `kullanicilar` ve `talepler` tabloları arasında `FOREIGN KEY` ilişkisi ve `utf8mb4_turkish_ci` karakter seti.

## Kullanılan Teknolojiler

* **Backend:** PHP (PDO ile parametreli sorgular)
* **Frontend:** HTML5, CSS3
* **Veritabanı:** MySQL / MariaDB (XAMPP)

## Kurulum ve Çalıştırma

1. Proje dosyalarını yerel sunucunun kök dizinine kopyalayın (örneğin `C:\xampp\htdocs\helpdesk`).
2. **phpMyAdmin** üzerinden `helpdesk_db` veritabanını oluşturun ve klasördeki `helpdesk_db.sql` dosyasını **İçe aktar** sekmesinden içeri alın.
3. Gerekirse `baglan.php` içindeki veritabanı bağlantı bilgilerini (`$host`, `$dbname`, `$username`, `$password`) kendi ortamınıza göre düzenleyin.
4. Tarayıcıdan `http://localhost/helpdesk/index.php` adresine gidin.

## Test Hesapları

* **Teknisyen:** `zeynep@kurum.com` / Şifre: `1234`
* **Kullanıcı:** `ahmet@kurum.com` / Şifre: `1234`