<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'classes/Product.php';
require_once 'classes/Category.php';
enforceMaintenanceIfNeeded();

// Ürün ID'sini al
$product_id = (int)($_GET['id'] ?? 0);

if (!$product_id) {
    header('HTTP/1.0 404 Not Found');
    include '404.php';
    exit;
}

// Ürün ve kategori sınıflarını başlat
$product = new Product();
$category = new Category();

// Ürün detaylarını çek
$product_data = $product->getById($product_id);

if (!$product_data) {
    header('HTTP/1.0 404 Not Found');
    include '404.php';
    exit;
}

// Benzer ürünleri çek
$related_products = $product->getRelated($product_id, $product_data['category_id'], 4);

// Galeri verilerini decode et
$gallery = json_decode($product_data['gallery'] ?? '[]', true);
$specifications = json_decode($product_data['specifications'] ?? '{}', true);
$faqs = json_decode($product_data['faqs'] ?? '[]', true);

// SEO bilgileri
$page_title = $product_data['meta_title'] ?: $product_data['name'] . " - AkustikPanel";
$page_description = $product_data['meta_description'] ?: $product_data['short_description'];
$page_keywords = $product_data['meta_keywords'] ?: "akustik panel, ses yalıtımı, " . $product_data['name'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($product_data['name']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($product_data['image']); ?>">
    <meta property="og:type" content="product">
    <meta property="og:url" content="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    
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
                <a href="products.php" class="text-gray-500 hover:text-primary">Ürünler</a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <?php if ($product_data['category_name']): ?>
                <a href="products.php?category=<?php echo $product_data['category_id']; ?>" class="text-gray-500 hover:text-primary">
                    <?php echo htmlspecialchars($product_data['category_name']); ?>
                </a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <?php endif; ?>
                <span class="text-gray-800"><?php echo htmlspecialchars($product_data['name']); ?></span>
            </nav>
        </div>
    </div>
    
    <!-- Product Detail -->
    <div class="py-12">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Product Images -->
                <div class="space-y-4">
                    <!-- Main Image -->
                    <div class="aspect-square bg-white rounded-lg shadow-lg overflow-hidden">
                        <img id="main-image" 
                             src="<?php echo htmlspecialchars($product_data['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product_data['name']); ?>" 
                             class="w-full h-full object-cover cursor-pointer lazy-load"
                             onclick="openImageModal(this.src)">
                    </div>
                    
                    <!-- Thumbnail Gallery -->
                    <?php if (!empty($gallery)): ?>
                    <div class="grid grid-cols-4 gap-2">
                        <div class="aspect-square bg-white rounded-lg shadow overflow-hidden cursor-pointer border-2 border-primary" 
                             onclick="changeMainImage('<?php echo htmlspecialchars($product_data['image']); ?>')">
                            <img src="<?php echo htmlspecialchars($product_data['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product_data['name']); ?>" 
                                 class="w-full h-full object-cover">
                        </div>
                        <?php foreach($gallery as $image): ?>
                        <div class="aspect-square bg-white rounded-lg shadow overflow-hidden cursor-pointer hover:border-primary border-2 border-transparent transition duration-300" 
                             onclick="changeMainImage('<?php echo htmlspecialchars($image); ?>')">
                            <img src="<?php echo htmlspecialchars($image); ?>" 
                                 alt="<?php echo htmlspecialchars($product_data['name']); ?>" 
                                 class="w-full h-full object-cover">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Product Info -->
                <div class="space-y-6">
                    <!-- Product Title -->
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <?php if ($product_data['featured']): ?>
                            <span class="bg-accent text-white px-3 py-1 rounded-full text-sm font-semibold">
                                Öne Çıkan
                            </span>
                            <?php endif; ?>
                            <span class="text-sm text-gray-500"><?php echo htmlspecialchars($product_data['category_name']); ?></span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                            <?php echo htmlspecialchars($product_data['name']); ?>
                        </h1>
                        <div class="text-3xl font-bold text-primary mb-4">
                            <?php echo number_format($product_data['price'], 2); ?> ₺
                        </div>
                    </div>
                    
                    <!-- Short Description -->
                    <div class="text-gray-600 text-lg">
                        <?php echo nl2br(htmlspecialchars($product_data['short_description'])); ?>
                    </div>
                    
                    <!-- Stock Status -->
                    <div class="flex items-center space-x-2">
                        <?php if ($product_data['stock_quantity'] > 0): ?>
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span class="text-green-600 font-medium">Stokta Mevcut</span>
                        <?php else: ?>
                        <i class="fas fa-times-circle text-red-500"></i>
                        <span class="text-red-600 font-medium">Stokta Yok</span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Specifications -->
                    <?php if (!empty($specifications)): ?>
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">Teknik Özellikler</h3>
                        <div class="space-y-3">
                            <?php foreach($specifications as $key => $value): ?>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-b-0">
                                <span class="font-medium text-gray-700"><?php echo htmlspecialchars(ucfirst($key)); ?>:</span>
                                <span class="text-gray-600"><?php echo htmlspecialchars($value); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Action Buttons -->
                    <div class="space-y-4">
                        <a href="contact.php?product=<?php echo $product_id; ?>" 
                           class="w-full bg-primary hover:bg-blue-700 text-white px-8 py-4 rounded-lg font-semibold transition duration-300 text-center block">
                            <i class="fas fa-envelope mr-2"></i>Teklif Al
                        </a>
                        <a href="contact.php?product=<?php echo $product_id; ?>&action=info" 
                           class="w-full border-2 border-primary text-primary hover:bg-primary hover:text-white px-8 py-4 rounded-lg font-semibold transition duration-300 text-center block">
                            <i class="fas fa-info-circle mr-2"></i>Detaylı Bilgi
                        </a>
                    </div>
                    
                    <!-- Share Buttons -->
                    <div class="flex items-center space-x-4 pt-4 border-t border-gray-200">
                        <span class="text-gray-600 font-medium">Paylaş:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                           target="_blank" 
                           class="text-blue-600 hover:text-blue-800 transition duration-300">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($product_data['name']); ?>" 
                           target="_blank" 
                           class="text-blue-400 hover:text-blue-600 transition duration-300">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="https://wa.me/?text=<?php echo urlencode($product_data['name'] . ' - ' . 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                           target="_blank" 
                           class="text-green-600 hover:text-green-800 transition duration-300">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Product Description -->
            <div class="mt-16">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Ürün Açıklaması</h2>
                    <div class="prose max-w-none text-gray-600">
                        <?php echo nl2br(htmlspecialchars($product_data['description'])); ?>
                    </div>
                </div>
            </div>

            <!-- FAQ -->
            <?php if (!empty($faqs)): ?>
            <div class="mt-16">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Sıkça Sorulan Sorular</h2>
                    <div class="space-y-4" id="faq-accordion">
                        <?php foreach ($faqs as $index => $faq): ?>
                        <div class="border border-gray-200 rounded-lg">
                            <button type="button" class="w-full text-left px-4 py-3 flex justify-between items-center" onclick="toggleFaq(<?php echo (int)$index; ?>)">
                                <span class="font-semibold text-gray-800"><?php echo htmlspecialchars($faq['q'] ?? ''); ?></span>
                                <i class="fas fa-chevron-down text-gray-500"></i>
                            </button>
                            <div id="faq-body-<?php echo (int)$index; ?>" class="px-4 pb-4 hidden">
                                <p class="text-gray-600"><?php echo nl2br(htmlspecialchars($faq['a'] ?? '')); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Related Products -->
            <?php if (!empty($related_products)): ?>
            <div class="mt-16">
                <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Benzer Ürünler</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php foreach($related_products as $related): ?>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300 card-hover">
                        <div class="relative">
                            <img src="<?php echo htmlspecialchars($related['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($related['name']); ?>" 
                                 class="w-full h-48 object-cover lazy-load">
                            <?php if ($related['featured']): ?>
                            <div class="absolute top-4 right-4 bg-accent text-white px-2 py-1 rounded-full text-xs font-semibold">
                                Öne Çıkan
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold mb-2 text-gray-800"><?php echo htmlspecialchars($related['name']); ?></h3>
                            <p class="text-gray-600 text-sm mb-3">
                                <?php echo htmlspecialchars(substr($related['short_description'], 0, 80)); ?>...
                            </p>
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-primary">
                                    <?php echo number_format($related['price'], 2); ?> ₺
                                </span>
                                <a href="product-detail.php?id=<?php echo $related['id']; ?>" 
                                   class="bg-primary hover:bg-blue-700 text-white px-3 py-2 rounded-lg transition duration-300 text-sm font-medium">
                                    Detay
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Image Modal -->
    <div id="image-modal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
        <div class="relative max-w-4xl max-h-full">
            <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300 z-10">
                <i class="fas fa-times"></i>
            </button>
            <img id="modal-image" src="" alt="" class="max-w-full max-h-full object-contain">
        </div>
    </div>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    
    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
    <script>
        function changeMainImage(src) {
            document.getElementById('main-image').src = src;
        }
        
        function openImageModal(src) {
            document.getElementById('modal-image').src = src;
            document.getElementById('image-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeImageModal() {
            document.getElementById('image-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        // ESC tuşu ile modal kapatma
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });
        
        // Modal dışına tıklayınca kapatma
        document.getElementById('image-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImageModal();
            }
        });

        function toggleFaq(index) {
            var el = document.getElementById('faq-body-' + index);
            if (!el) return;
            if (el.classList.contains('hidden')) {
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
