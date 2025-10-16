<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'classes/Product.php';
require_once 'classes/Category.php';
enforceMaintenanceIfNeeded();

// Sayfalama parametreleri
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = (int) getSetting('products_per_page', 12);
$category_id = !empty($_GET['category']) ? (int)$_GET['category'] : null;
$search = !empty($_GET['search']) ? sanitizeInput($_GET['search']) : null;

// Ürün ve kategori sınıflarını başlat
$product = new Product();
$category = new Category();

// Verileri çek
$products = $product->getAll($page, $limit, $category_id, $search);
$total_products = $product->getTotal($category_id, $search);
$categories = $category->getActive();

// Sayfalama hesaplama
$pagination = calculatePagination($page, $total_products, $limit);

// SEO bilgileri
$page_title = "Ürünlerimiz - AkustikPanel";
$page_description = "Profesyonel akustik panel çözümleri. Yüksek kaliteli ses yalıtım ürünleri, modern tasarım ve uygun fiyatlarla.";

if ($category_id) {
    $selected_category = $category->getById($category_id);
    if ($selected_category) {
        $page_title = $selected_category['name'] . " - AkustikPanel";
        $page_description = $selected_category['description'] ?? $page_description;
    }
}

if ($search) {
    $page_title = "'{$search}' Arama Sonuçları - AkustikPanel";
    $page_description = "Arama terimi '{$search}' için bulunan ürünler.";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="akustik panel, ses yalıtımı, akustik malzeme, ses emici panel, ürünler">
    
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
                <span class="text-gray-800">Ürünler</span>
                <?php if ($category_id && $selected_category): ?>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="text-gray-800"><?php echo htmlspecialchars($selected_category['name']); ?></span>
                <?php endif; ?>
            </nav>
        </div>
    </div>
    
    <!-- Page Header -->
    <div class="bg-primary text-white py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-3xl md:text-5xl font-bold mb-4">
                    <?php if ($search): ?>
                        "<?php echo htmlspecialchars($search); ?>" Arama Sonuçları
                    <?php elseif ($category_id && $selected_category): ?>
                        <?php echo htmlspecialchars($selected_category['name']); ?>
                    <?php else: ?>
                        Ürünlerimiz
                    <?php endif; ?>
                </h1>
                <p class="text-xl opacity-90">
                    <?php if ($search): ?>
                        Arama terimi için <?php echo $total_products; ?> ürün bulundu
                    <?php elseif ($category_id && $selected_category): ?>
                        <?php echo htmlspecialchars($selected_category['description'] ?? 'Kaliteli akustik panel çözümleri'); ?>
                    <?php else: ?>
                        Profesyonel akustik panel çözümleri ile mekanlarınızın ses kalitesini artırın
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Filters and Search -->
    <div class="bg-white border-b py-6">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-6 items-center justify-between">
                <!-- Search -->
                <div class="w-full lg:w-1/3">
                    <form method="GET" class="relative">
                        <input type="text" 
                               name="search" 
                               value="<?php echo htmlspecialchars($search ?? ''); ?>"
                               placeholder="Ürün ara..." 
                               class="w-full px-4 py-3 pl-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <?php if ($category_id): ?>
                        <input type="hidden" name="category" value="<?php echo $category_id; ?>">
                        <?php endif; ?>
                    </form>
                </div>
                
                <!-- Category Filters -->
                <div class="flex flex-wrap gap-2">
                    <a href="products.php<?php echo $search ? '?search=' . urlencode($search) : ''; ?>" 
                       class="px-4 py-2 rounded-lg font-medium transition duration-300 <?php echo !$category_id ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                        Tümü
                    </a>
                    <?php foreach($categories as $cat): ?>
                    <a href="products.php?category=<?php echo $cat['id']; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                       class="px-4 py-2 rounded-lg font-medium transition duration-300 <?php echo $category_id == $cat['id'] ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                
                <!-- Results Count -->
                <div class="text-gray-600">
                    <span class="font-medium"><?php echo $total_products; ?></span> ürün bulundu
                </div>
            </div>
        </div>
    </div>
    
    <!-- Products Grid -->
    <div class="py-12">
        <div class="container mx-auto px-4">
            <?php if (empty($products)): ?>
            <!-- No Results -->
            <div class="text-center py-16">
                <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-2">Ürün Bulunamadı</h3>
                <p class="text-gray-500 mb-6">
                    <?php if ($search): ?>
                        "<?php echo htmlspecialchars($search); ?>" arama terimi için ürün bulunamadı.
                    <?php else: ?>
                        Bu kategoride henüz ürün bulunmuyor.
                    <?php endif; ?>
                </p>
                <a href="products.php" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                    Tüm Ürünleri Görüntüle
                </a>
            </div>
            <?php else: ?>
            <!-- Products Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 products-grid-2cols">
                <?php foreach($products as $product_item): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300 card-hover">
                    <div class="relative">
                        <img src="<?php echo htmlspecialchars($product_item['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product_item['name']); ?>" 
                             class="w-full h-64 object-cover lazy-load">
                        <?php if ($product_item['featured']): ?>
                        <div class="absolute top-4 right-4 bg-accent text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Öne Çıkan
                        </div>
                        <?php endif; ?>
                        <?php if ($product_item['stock_quantity'] == 0): ?>
                        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                            <span class="bg-red-500 text-white px-4 py-2 rounded-lg font-semibold">
                                Stokta Yok
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <div class="mb-2">
                            <span class="text-sm text-gray-500"><?php echo htmlspecialchars($product_item['category_name']); ?></span>
                        </div>
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">
                            <?php echo htmlspecialchars($product_item['name']); ?>
                        </h3>
                        <p class="text-gray-600 mb-4 text-sm">
                            <?php echo htmlspecialchars(substr($product_item['short_description'], 0, 100)); ?>
                            <?php if (strlen($product_item['short_description']) > 100): ?>...<?php endif; ?>
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-primary">
                                <?php echo number_format($product_item['price'], 2); ?> ₺
                            </span>
                            <a href="product-detail.php?id=<?php echo $product_item['id']; ?>" 
                               class="bg-primary hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-300 text-sm font-medium">
                                Detayları Gör
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
            <div class="mt-12">
                <div class="pagination">
                    <?php if ($pagination['has_prev']): ?>
                    <a href="?page=<?php echo $pagination['prev_page']; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                       class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-primary hover:text-white transition duration-300">
                        <i class="fas fa-chevron-left mr-2"></i>Önceki
                    </a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($pagination['total_pages'], $page + 2); $i++): ?>
                    <a href="?page=<?php echo $i; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                       class="px-4 py-2 border border-gray-300 rounded-lg transition duration-300 <?php echo $i == $page ? 'bg-primary text-white border-primary' : 'hover:bg-primary hover:text-white'; ?>">
                        <?php echo $i; ?>
                    </a>
                    <?php endfor; ?>
                    
                    <?php if ($pagination['has_next']): ?>
                    <a href="?page=<?php echo $pagination['next_page']; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                       class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-primary hover:text-white transition duration-300">
                        Sonraki<i class="fas fa-chevron-right ml-2"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- CTA Section -->
    <section class="py-16 bg-primary text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Size Özel Çözüm Arıyorsunuz?</h2>
            <p class="text-xl mb-8 opacity-90">Uzman ekibimiz size en uygun akustik panel çözümünü sunar</p>
            <a href="contact.php" class="bg-accent hover:bg-yellow-500 text-white px-8 py-4 rounded-lg font-semibold transition duration-300 transform hover:scale-105">
                Ücretsiz Keşif Talep Edin
            </a>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    
    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>
