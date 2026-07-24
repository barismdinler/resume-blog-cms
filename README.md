# Resume & Blog CMS

PHP (PDO) ve MySQL üzerine kurulu, admin panelli bir içerik yönetim sistemi. Portfolyo, blog, kategori, yorum ve mesaj modüllerini tek bir panelden yöneten, AJAX tabanlı bir web uygulaması.

<p align="center">
  <img src="Documantion/image/website-home.jpg" width="90%" alt="Ana Sayfa" />
</p>

---

## Amaç

Statik bir CV/portfolyo sitesi yerine, veritabanı destekli, admin panelden içerik güncellemesi yapılabilen bir sistem kurmak. Sayfa yönlendirme, CRUD işlemleri, dosya yükleme ve zengin metin editörü entegrasyonu gibi tipik bir CMS'in temel bileşenlerini sıfırdan inşa etme pratiği.

---

## Teknik Yapı

![PHP](https://img.shields.io/badge/Backend-PHP%20(PDO)-777bb4)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1)
![jQuery/AJAX](https://img.shields.io/badge/Frontend-jQuery%20%2F%20AJAX-0769AD)
![ApexCharts](https://img.shields.io/badge/Charts-ApexCharts.js-FF6600)
![CKEditor](https://img.shields.io/badge/Editor-CKEditor%205-2BA3D3)

- **Veritabanı erişimi:** PDO + prepared statements (parametrik sorgular) — tüm CRUD işlemlerinde SQL injection'a karşı koruma
- **Sayfa yönlendirme:** `page.php` üzerinden tek giriş noktalı, `$_POST['pageUrl']` parametresine göre `require_once` ile ilgili view dosyasını yükleyen basit bir router
- **Veri işlemleri (process katmanı):** her modül için ayrı process dosyası (`project-process.php`, `comment-process.php`, `message-process.php` vb.) — ekleme/güncelleme/silme işlemleri JSON response dönerek frontend'e AJAX üzerinden bildirilir
- **Dosya yükleme:** `move_uploaded_file()` ile görsel yükleme, MIME type kontrolü, benzersiz dosya adı üretimi (`uniqid()` prefix), güncelleme sırasında eski dosyanın silinmesi (`unlink()`)
- **Zengin metin editörü:** CKEditor 5 (Decoupled Editor), blog içerik editörü için özel bir `UploadAdapter` sınıfı ile entegre edilmiş — editör içinden yapılan görsel yüklemeleri `image-process.php` endpoint'ine `XMLHttpRequest` ile gönderiyor
- **Veri görselleştirme:** ApexCharts ile günlük/aylık ziyaret-okuma-yorum istatistikleri; SQL tarafında `GROUP BY YEAR(), MONTH()` ile aylık toplulaştırma
- **SEO-friendly URL:** başlıklardan `seoLink()` fonksiyonu ile slug üretimi

---

## Modüller

| Modül | İşlev |
|---|---|
| **Dashboard** | Günlük/aylık ziyaret, okuma, yorum istatistikleri (ApexCharts) |
| **Portfolyo / Blog** | Kategoriye bağlı içerik CRUD, görsel yükleme, SEO URL üretimi |
| **Kategori** | Blog/portfolyo için ayrı tipte kategori yönetimi |
| **Yorum** | Durum yönetimi (onay/red/sabitleme), yanıt ekleme/silme |
| **Mesaj** | Gelen iletişim formu mesajlarını okuma/silme |
| **Kimlik doğrulama** | Session + "beni hatırla" cookie mekanizması, `logout.php` ile session sonlandırma |

---

## Ekran Görüntüleri

<p align="center">
  <img src="Documantion/image/admin-dashboard.jpg" width="90%" alt="Admin Dashboard" />
</p>

<p align="center">
  <img src="Documantion/image/portfolio.jpg" width="90%" alt="Portfolyo Yönetimi" />
</p>

---

Ekran görüntülerindeki içerikler demo amaçlı örnek verilerdir.
