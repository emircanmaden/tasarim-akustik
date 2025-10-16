# AkustikPanel - Profesyonel Ses Yalıtım Web Sitesi

Modern, responsive ve güvenli bir akustik panel web sitesi. PHP 8+ ile geliştirilmiş, Tailwind CSS ile tasarlanmış ve tam özellikli admin paneli içeren profesyonel bir web uygulaması.

## 🚀 Özellikler

### Frontend
- **Responsive Tasarım**: Mobil öncelikli, tüm cihazlarda mükemmel görünüm
- **Modern UI/UX**: Tailwind CSS ile şık ve kullanıcı dostu arayüz
- **SEO Optimizasyonu**: Arama motorları için optimize edilmiş yapı
- **Performans**: Lazy loading, resim optimizasyonu ve hızlı yükleme
- **Erişilebilirlik**: WCAG standartlarına uygun tasarım

### Backend
- **PHP 8+**: Modern PHP özellikleri ile geliştirilmiş
- **PDO & Prepared Statements**: Güvenli veritabanı işlemleri
- **MVC Yapısı**: Temiz ve sürdürülebilir kod organizasyonu
- **Güvenlik**: CSRF, XSS, SQL Injection koruması
- **Rate Limiting**: Spam ve kötüye kullanım koruması

### Admin Paneli
- **CRUD İşlemleri**: Ürün, kategori ve mesaj yönetimi
- **Dashboard**: Detaylı istatistikler ve hızlı erişim
- **Güvenli Giriş**: Session tabanlı kimlik doğrulama
- **Responsive Admin**: Mobil cihazlarda da kullanılabilir

## 📁 Proje Yapısı

```
akustikpanel/
├── admin/                  # Admin panel dosyaları
│   ├── includes/          # Admin ortak dosyalar
│   ├── dashboard.php      # Ana dashboard
│   ├── login.php         # Admin girişi
│   ├── products.php      # Ürün yönetimi
│   └── messages.php      # Mesaj yönetimi
├── api/                   # API endpoint'leri
│   ├── contact.php       # İletişim formu API
│   └── search.php        # Arama API
├── assets/               # Statik dosyalar
│   ├── css/             # CSS dosyaları
│   ├── js/              # JavaScript dosyaları
│   └── images/          # Resim dosyaları
├── classes/              # PHP sınıfları
│   ├── Product.php      # Ürün sınıfı
│   ├── Category.php     # Kategori sınıfı
│   ├── Contact.php      # İletişim sınıfı
│   └── Security.php     # Güvenlik sınıfı
├── config/              # Konfigürasyon dosyaları
│   └── database.php     # Veritabanı bağlantısı
├── database/            # Veritabanı dosyaları
│   └── schema.sql       # Veritabanı şeması
├── includes/            # Ortak dosyalar
│   ├── functions.php    # Yardımcı fonksiyonlar
│   ├── header.php       # Site başlığı
│   ├── footer.php       # Site alt bilgisi
│   └── seo.php          # SEO yardımcıları
├── uploads/             # Yüklenen dosyalar
├── index.php            # Ana sayfa
├── products.php         # Ürünler sayfası
├── product-detail.php   # Ürün detay sayfası
├── contact.php          # İletişim sayfası
├── 404.php              # 404 hata sayfası
├── 500.php              # 500 hata sayfası
├── .htaccess            # Apache konfigürasyonu
├── robots.txt           # Arama motoru direktifleri
├── sitemap.xml          # Site haritası
└── README.md            # Bu dosya
```

## 🛠️ Kurulum

### Gereksinimler
- PHP 7.4 veya üzeri
- MySQL 5.7 veya üzeri
- Apache/Nginx web sunucusu
- mod_rewrite etkin

### Adım 1: Dosyaları Yükleme
```bash
# Projeyi klonlayın veya dosyaları sunucunuza yükleyin
git clone [repository-url] akustikpanel
cd akustikpanel
```

### Adım 2: Veritabanı Kurulumu
1. phpMyAdmin'e giriş yapın
2. Yeni bir veritabanı oluşturun: `akustikpanel_db`
3. `database/schema.sql` dosyasını import edin
4. Veritabanı bağlantı bilgilerini `config/database.php` dosyasında güncelleyin

Mevcut kurulumları yükseltirken yeni `faqs` alanını eklemek için:

```sql
ALTER TABLE products ADD COLUMN faqs JSON NULL AFTER specifications;
```

### Adım 3: Konfigürasyon
```php
// config/database.php dosyasını düzenleyin
define('DB_HOST', 'localhost');
define('DB_NAME', 'akustikpanel_db');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### Adım 4: Dosya İzinleri
```bash
# Uploads klasörü için yazma izni
chmod 755 uploads/
chmod 755 logs/
```

### Adım 5: Admin Girişi
- URL: `https://yourdomain.com/admin/`
- Kullanıcı Adı: `admin`
- Şifre: `admin123`

## 🔧 Konfigürasyon

### .htaccess Ayarları
- Gzip sıkıştırma etkin
- Browser caching yapılandırılmış
- SEO dostu URL'ler
- Güvenlik başlıkları

### SEO Ayarları
- Meta tag'ler otomatik oluşturuluyor
- Structured data (JSON-LD) desteği
- Sitemap otomatik güncelleniyor
- Open Graph ve Twitter Card desteği

## 🎨 Özelleştirme

### Tema Renkleri
```css
/* Tailwind config'de değiştirilebilir */
primary: '#1e40af'    // Ana renk
secondary: '#64748b'  // İkincil renk
accent: '#f59e0b'     // Vurgu rengi
```

### Logo ve Marka
- Logo: `assets/images/logo.png`
- Favicon: `assets/images/favicon.ico`
- Open Graph resmi: `assets/images/og-default.jpg`

## 📱 Responsive Tasarım

- **Mobile First**: Mobil cihazlar öncelikli
- **Breakpoints**: 
  - Mobile: < 768px
  - Tablet: 768px - 1024px
  - Desktop: > 1024px

## 🔒 Güvenlik Özellikleri

- **CSRF Koruması**: Tüm formlarda token kontrolü
- **XSS Koruması**: Input sanitization
- **SQL Injection**: PDO prepared statements
- **Rate Limiting**: API endpoint'lerde sınırlama
- **File Upload**: Güvenli dosya yükleme
- **Session Security**: Güvenli session yönetimi

## 📊 Performans Optimizasyonu

- **Lazy Loading**: Resimler için gecikmeli yükleme
- **Image Optimization**: Otomatik resim sıkıştırma
- **Gzip Compression**: Dosya sıkıştırma
- **Browser Caching**: Tarayıcı önbellekleme
- **Minification**: CSS/JS minifikasyonu

## 🚀 Deployment

### Production Ortamı
1. `config/database.php` dosyasında production veritabanı bilgilerini güncelleyin
2. `.htaccess` dosyasında HTTPS yönlendirmesini etkinleştirin
3. Error reporting'i kapatın
4. Admin şifresini değiştirin

### SSL Sertifikası
```apache
# .htaccess dosyasında HTTPS yönlendirmesi
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## 📈 SEO ve Analytics

### Google Analytics
```javascript
// assets/js/main.js dosyasına ekleyin
gtag('config', 'GA_MEASUREMENT_ID');
```

### Search Console
- Sitemap URL'si: `https://yourdomain.com/sitemap.xml`
- Robots.txt: `https://yourdomain.com/robots.txt`

## 🐛 Hata Ayıklama

### Log Dosyaları
- Hata logları: `logs/error.log`
- Güvenlik logları: `logs/security.log`

### Debug Modu
```php
// config/database.php dosyasında
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## 📞 Destek

- **Email**: info@akustikpanel.com
- **Telefon**: +90 (212) 555 0123
- **Dokümantasyon**: Bu README dosyası

## 📄 Lisans

Bu proje MIT lisansı altında lisanslanmıştır. Detaylar için `LICENSE` dosyasına bakın.

## 🤝 Katkıda Bulunma

1. Fork yapın
2. Feature branch oluşturun (`git checkout -b feature/amazing-feature`)
3. Commit yapın (`git commit -m 'Add amazing feature'`)
4. Push yapın (`git push origin feature/amazing-feature`)
5. Pull Request oluşturun

## 📝 Changelog

### v1.0.0 (2024-01-01)
- İlk sürüm yayınlandı
- Temel CRUD işlemleri
- Admin paneli
- Responsive tasarım
- SEO optimizasyonu
- Güvenlik özellikleri

---

**Not**: Bu proje eğitim amaçlı geliştirilmiştir. Production ortamında kullanmadan önce güvenlik testlerini yapın ve gerekli optimizasyonları uygulayın.
