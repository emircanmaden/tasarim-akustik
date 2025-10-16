<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
enforceMaintenanceIfNeeded();
$maintenance = isMaintenanceMode();

// Ana sayfa verilerini çek
$sliderItems = getSliderItems();
$featuredProducts = getFeaturedProducts((int) getSetting('featured_products_count', 6));
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akustik Panel - Profesyonel Ses Yalıtım Çözümleri</title>
    <meta name="description" content="Profesyonel akustik panel çözümleri ile ses yalıtımı. Yüksek kaliteli akustik paneller, ses emici malzemeler ve uzman danışmanlık hizmeti.">
    <meta name="keywords" content="akustik panel, ses yalıtımı, akustik malzeme, ses emici panel">
    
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
    
    <!-- Maintenance banner -->
    <?php if ($maintenance): ?>
    <div class="bg-yellow-100 border-b border-yellow-300 text-yellow-900">
        <div class="container mx-auto px-4 py-3 text-center text-sm">Sitede bakım çalışması bulunmaktadır. Bazı fonksiyonlar geçici olarak devre dışı olabilir.</div>
    </div>
    <?php endif; ?>

    <!-- Hero / Slider Section -->
    <?php if (!empty($sliderItems)): ?>
    <section class="relative text-white">
        <div class="relative overflow-hidden">
            <div id="hero-slides" class="relative">
                <?php foreach ($sliderItems as $index => $slide): ?>
                <div class="hero-slide <?php echo $index === 0 ? '' : 'hidden'; ?> relative">
                    <div class="absolute inset-0" style="background-image:url('<?php echo htmlspecialchars($slide['image']); ?>'); background-size:cover; background-position:center;"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/30"></div>
                    <div class="relative py-20 md:py-28">
                        <div class="container mx-auto px-4">
                            <div class="max-w-4xl mx-auto text-center">
                                <h1 class="text-4xl md:text-6xl font-bold mb-4"><?php echo htmlspecialchars($slide['title']); ?></h1>
                                <?php if (!empty($slide['subtitle'])): ?>
                                <p class="text-lg md:text-2xl mb-4 opacity-90"><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($slide['description'])): ?>
                                <p class="text-base md:text-lg mb-8 opacity-90"><?php echo htmlspecialchars($slide['description']); ?></p>
                                <?php endif; ?>
                                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                    <?php if (!empty($slide['button_text']) && !empty($slide['button_url'])): ?>
                                    <a href="<?php echo htmlspecialchars($slide['button_url']); ?>" class="bg-accent hover:bg-yellow-500 text-white px-8 py-4 rounded-lg font-semibold transition duration-300 transform hover:scale-105">
                                        <?php echo htmlspecialchars($slide['button_text']); ?>
                                    </a>
                                    <?php endif; ?>
                                    <a href="products.php" class="border-2 border-white hover:bg-white hover:text-primary text-white px-8 py-4 rounded-lg font-semibold transition duration-300">
                                        Ürünlerimizi İnceleyin
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <!-- Controls -->
            <button type="button" aria-label="Önceki" class="prev-slide absolute left-3 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/60 text-white w-10 h-10 rounded-full flex items-center justify-center"><i class="fas fa-chevron-left"></i></button>
            <button type="button" aria-label="Sonraki" class="next-slide absolute right-3 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/60 text-white w-10 h-10 rounded-full flex items-center justify-center"><i class="fas fa-chevron-right"></i></button>
            <!-- Dots -->
            <div class="absolute bottom-4 left-0 right-0 flex items-center justify-center gap-2">
                <?php foreach ($sliderItems as $index => $_): ?>
                <button class="hero-dot w-2.5 h-2.5 rounded-full <?php echo $index === 0 ? 'bg-white' : 'bg-white/50'; ?>" data-index="<?php echo $index; ?>" aria-label="Slayt <?php echo $index+1; ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php else: ?>
    <section class="relative bg-gradient-to-r from-primary to-blue-600 text-white py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Profesyonel Akustik Panel Çözümleri</h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90">Ses yalıtımında uzman ekibimizle, modern ve estetik akustik paneller ile mekanlarınızı dönüştürün</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="products.php" class="bg-accent hover:bg-yellow-500 text-white px-8 py-4 rounded-lg font-semibold transition duration-300 transform hover:scale-105">
                        Ürünlerimizi İnceleyin
                    </a>
                    <a href="contact.php" class="border-2 border-white hover:bg-white hover:text-primary text-white px-8 py-4 rounded-lg font-semibold transition duration-300">
                        İletişime Geçin
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Neden Bizi Tercih Etmelisiniz?</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Profesyonel akustik çözümlerle mekanlarınızın ses kalitesini artırın</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 products-grid-2cols">
                <div class="text-center p-6 rounded-lg shadow-lg hover:shadow-xl transition duration-300">
                    <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-volume-up text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Ses Kalitesi</h3>
                    <p class="text-gray-600">Yüksek kaliteli malzemelerle üretilen panellerimiz mükemmel ses yalıtımı sağlar.</p>
                </div>
                
                <div class="text-center p-6 rounded-lg shadow-lg hover:shadow-xl transition duration-300">
                    <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-palette text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Estetik Tasarım</h3>
                    <p class="text-gray-600">Modern ve şık tasarımlarımızla mekanlarınızın görsel kalitesini artırın.</p>
                </div>
                
                <div class="text-center p-6 rounded-lg shadow-lg hover:shadow-xl transition duration-300">
                    <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tools text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Uzman Montaj</h3>
                    <p class="text-gray-600">Deneyimli ekibimizle profesyonel montaj ve kurulum hizmeti sunuyoruz.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Products Preview -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Öne Çıkan Ürünlerimiz</h2>
                <p class="text-lg text-gray-600">En popüler akustik panel modellerimizi keşfedin</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 products-grid-2cols">
                <?php foreach($featuredProducts as $product): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="relative">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="w-full h-64 object-cover lazy-load">
                        <div class="absolute top-4 right-4 bg-accent text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Öne Çıkan
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-primary"><?php echo number_format($product['price'], 2); ?> ₺</span>
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>" 
                               class="bg-primary hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-300">
                                Detayları Gör
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-12">
                <a href="products.php" class="bg-primary hover:bg-blue-700 text-white px-8 py-4 rounded-lg font-semibold transition duration-300">
                    Tüm Ürünleri Görüntüle
                </a>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="py-16 bg-primary text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Projeniz İçin Ücretsiz Keşif</h2>
            <p class="text-xl mb-8 opacity-90">Uzman ekibimiz mekanınızı inceleyerek en uygun akustik çözümü sunar</p>
            <a href="contact.php" class="bg-accent hover:bg-yellow-500 text-white px-8 py-4 rounded-lg font-semibold transition duration-300 transform hover:scale-105">
                Hemen İletişime Geçin
            </a>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    
    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>