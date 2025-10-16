<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'classes/Contact.php';
require_once 'classes/Product.php';
enforceMaintenanceIfNeeded();

// CSRF token oluştur
$csrf_token = generateCSRFToken();

// Flash mesajları kontrol et
$success_message = getFlashMessage('success');
$error_message = getFlashMessage('error');

// Ürün bilgisi (eğer ürün sayfasından geliyorsa)
$product_info = null;
if (!empty($_GET['product'])) {
    $product = new Product();
    $product_info = $product->getById((int)$_GET['product']);
}

// SEO bilgileri
$page_title = "İletişim - AkustikPanel";
$page_description = "AkustikPanel ile iletişime geçin. Profesyonel akustik panel çözümleri için uzman ekibimizden destek alın.";
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="iletişim, akustik panel, ses yalıtımı, teklif, danışmanlık">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#64748b',
                        accent: '#f59e0b'
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <?php include 'includes/header.php'; ?>
    
    <!-- Breadcrumb -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="index.php" class="text-gray-500 hover:text-primary">Anasayfa</a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="text-gray-800">İletişim</span>
            </nav>
        </div>
    </div>
    
    <!-- Page Header -->
    <div class="bg-primary text-white py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-3xl md:text-5xl font-bold mb-4">İletişime Geçin</h1>
                <p class="text-xl opacity-90">Profesyonel akustik panel çözümleri için uzman ekibimizle iletişime geçin</p>
            </div>
        </div>
    </div>
    
    <!-- Contact Content -->
    <div class="py-16">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Mesaj Gönderin</h2>
                    
                    <!-- Flash Messages -->
                    <?php if ($success_message): ?>
                    <div class="alert alert-success mb-6">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($error_message): ?>
                    <div class="alert alert-error mb-6">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isContactFormEnabled()): ?>
                    <form id="contact-form" data-validate class="space-y-6">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        
                        <!-- Product Info (if coming from product page) -->
                        <?php if ($product_info): ?>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <h3 class="font-semibold text-blue-800 mb-2">Ürün Bilgisi</h3>
                            <p class="text-blue-700"><?php echo htmlspecialchars($product_info['name']); ?></p>
                            <input type="hidden" name="product_id" value="<?php echo $product_info['id']; ?>">
                        </div>
                        <?php endif; ?>
                        
                        <!-- Name -->
                        <div>
                            <label for="name" class="form-label">Ad Soyad *</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   required 
                                   class="form-input"
                                   placeholder="Adınızı ve soyadınızı giriniz">
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label for="email" class="form-label">Email Adresi *</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   required 
                                   class="form-input"
                                   placeholder="email@example.com">
                        </div>
                        
                        <!-- Phone -->
                        <div>
                            <label for="phone_local" class="form-label">Telefon Numarası</label>
                            <div class="flex gap-2">
                                <select id="phone_country" class="form-input w-32">
                                    <option value="+90" selected>+90 TR</option>
                                    <option value="+1">+1 US</option>
                                    <option value="+44">+44 UK</option>
                                    <option value="+49">+49 DE</option>
                                    <option value="+33">+33 FR</option>
                                </select>
                                <input type="text" 
                                       id="phone_local" 
                                       class="form-input flex-1"
                                       placeholder="5XXXXXXXXX" 
                                       inputmode="numeric"
                                       maxlength="10"
                                       pattern="[0-9]{7,10}">
                            </div>
                            <input type="hidden" name="phone" id="phone_full">
                            <p class="text-xs text-gray-500 mt-1">Varsayılan ülke kodu Türkiye (+90). Ülke kodunu değiştirebilir, en fazla 10 haneli yerel numara girebilirsiniz.</p>
                        </div>
                        
                        <!-- Subject -->
                        <div>
                            <label for="subject" class="form-label">Konu</label>
                            <select id="subject" name="subject" class="form-input">
                                <option value="">Konu seçiniz</option>
                                <option value="Genel Bilgi">Genel Bilgi</option>
                                <option value="Ürün Bilgisi">Ürün Bilgisi</option>
                                <option value="Teklif Talebi">Teklif Talebi</option>
                                <option value="Montaj Hizmeti">Montaj Hizmeti</option>
                                <option value="Teknik Destek">Teknik Destek</option>
                                <option value="Diğer">Diğer</option>
                            </select>
                        </div>
                        
                        <!-- Message -->
                        <div>
                            <label for="message" class="form-label">Mesaj *</label>
                            <textarea id="message" 
                                      name="message" 
                                      required 
                                      rows="6" 
                                      class="form-textarea"
                                      placeholder="Mesajınızı buraya yazınız..."></textarea>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="w-full bg-primary hover:bg-blue-700 text-white px-8 py-4 rounded-lg font-semibold transition duration-300">
                            <i class="fas fa-paper-plane mr-2"></i>Mesajı Gönder
                        </button>
                    </form>
                    <?php else: ?>
                    <div class="p-6 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">
                        İletişim formu şu anda geçici olarak devre dışıdır. Lütfen aşağıdaki telefon veya email üzerinden bize ulaşın.
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Contact Info -->
                <div class="space-y-8">
                    <!-- Contact Details -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold mb-6 text-gray-800">İletişim Bilgileri</h2>
                        
                        <div class="space-y-6">
                            <!-- Address -->
                            <div class="flex items-start">
                                <div class="bg-primary text-white w-12 h-12 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Adres</h3>
                                    <p class="text-gray-600"><?php echo nl2br(htmlspecialchars(getSetting('contact_address', 'Şerifali Mahallesi, Alptekin Caddesi, No: 12/1, Ümraniye/İstanbul - TÜRKİYE'))); ?></p>
                                </div>
                            </div>
                            
                            <!-- Phone -->
                            <div class="flex items-start">
                                <div class="bg-primary text-white w-12 h-12 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Telefon</h3>
                                    <p class="text-gray-600">
                                        <a href="tel:<?php echo preg_replace('/[^0-9\+]/','', getSetting('contact_phone', '+90 (212) 555 0123')); ?>" class="hover:text-primary transition duration-300">
                                            <?php echo htmlspecialchars(getSetting('contact_phone', '+90 (212) 555 0123')); ?>
                                        </a>
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Email -->
                            <div class="flex items-start">
                                <div class="bg-primary text-white w-12 h-12 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Email</h3>
                                    <p class="text-gray-600">
                                        <a href="mailto:<?php echo htmlspecialchars(getSetting('contact_email', 'info@akustikpanel.com')); ?>" class="hover:text-primary transition duration-300">
                                            <?php echo htmlspecialchars(getSetting('contact_email', 'info@akustikpanel.com')); ?>
                                        </a>
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Working Hours -->
                            <div class="flex items-start">
                                <div class="bg-primary text-white w-12 h-12 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Çalışma Saatleri</h3>
                                    <p class="text-gray-600">
                                        Pazartesi - Cuma: 09:00 - 18:00<br>
                                        Cumartesi: 09:00 - 15:00<br>
                                        Pazar: Kapalı
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Map -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold mb-6 text-gray-800">Konum</h2>
                        <div class="aspect-video bg-gray-200 rounded-lg overflow-hidden">
                            <?php 
                            $mapsEmbed = trim((string) getSetting('google_maps_embed', ''));
                            if (!$mapsEmbed) {
                                $mapsEmbed = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12044.631!2d29.13!3d41.02!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zSXTEn2Zhbg!5e0!3m2!1str!2str!4v1700000000000';
                            }
                            ?>
                            <div style="position:relative;width:100%;padding-bottom:56.25%;overflow:hidden;">
                                <iframe src="<?php echo htmlspecialchars($mapsEmbed); ?>" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold mb-6 text-gray-800">Sosyal Medya</h2>
                        <?php 
                        $fb = getSetting('social_facebook','');
                        $ig = getSetting('social_instagram','');
                        $li = getSetting('social_linkedin','');
                        $yt = getSetting('social_youtube','');
                        ?>
                        <div class="flex space-x-4">
                            <?php if ($fb): ?>
                            <a href="<?php echo htmlspecialchars($fb); ?>" target="_blank" rel="noopener" class="bg-blue-600 hover:bg-blue-700 text-white w-12 h-12 rounded-lg flex items-center justify-center transition duration-300" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($ig): ?>
                            <a href="<?php echo htmlspecialchars($ig); ?>" target="_blank" rel="noopener" class="bg-pink-600 hover:bg-pink-700 text-white w-12 h-12 rounded-lg flex items-center justify-center transition duration-300" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($li): ?>
                            <a href="<?php echo htmlspecialchars($li); ?>" target="_blank" rel="noopener" class="bg-blue-700 hover:bg-blue-800 text-white w-12 h-12 rounded-lg flex items-center justify-center transition duration-300" aria-label="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($yt): ?>
                            <a href="<?php echo htmlspecialchars($yt); ?>" target="_blank" rel="noopener" class="bg-red-600 hover:bg-red-700 text-white w-12 h-12 rounded-lg flex items-center justify-center transition duration-300" aria-label="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FAQ Section -->
    <div class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Sıkça Sorulan Sorular</h2>
                
                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-2 text-gray-800">Akustik panel montajı ne kadar sürer?</h3>
                        <p class="text-gray-600">Montaj süresi mekanın büyüklüğüne ve panel sayısına göre değişir. Genellikle 1-3 gün arasında tamamlanır.</p>
                    </div>
                    
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-2 text-gray-800">Hangi malzemeler kullanılıyor?</h3>
                        <p class="text-gray-600">Yüksek kaliteli melamin köpük ve poliüretan malzemeler kullanarak üretim yapıyoruz.</p>
                    </div>
                    
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-2 text-gray-800">Garanti süresi ne kadar?</h3>
                        <p class="text-gray-600">Tüm ürünlerimiz 2 yıl garanti kapsamındadır. Montaj hizmeti için 1 yıl garanti veriyoruz.</p>
                    </div>
                    
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold mb-2 text-gray-800">Ücretsiz keşif hizmeti var mı?</h3>
                        <p class="text-gray-600">Evet, İstanbul içi tüm bölgeler için ücretsiz keşif ve ölçüm hizmeti sunuyoruz.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    
    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>
