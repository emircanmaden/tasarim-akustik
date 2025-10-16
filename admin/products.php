<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Product.php';
require_once '../classes/Category.php';

// Admin giriş kontrolü
requireAdmin();

// Sayfalama parametreleri
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$search = !empty($_GET['search']) ? sanitizeInput($_GET['search']) : null;
$category_id = !empty($_GET['category']) ? (int)$_GET['category'] : null;

// Ürün ve kategori sınıflarını başlat
$product = new Product();
$category = new Category();

// Verileri çek
$products = $product->getAll($page, $limit, $category_id, $search);
$total_products = $product->getTotal($category_id, $search);
$categories = $category->getActive();

// Sayfalama hesaplama
$pagination = calculatePagination($page, $total_products, $limit);

// Flash mesajları
$success_message = getFlashMessage('success');
$error_message = getFlashMessage('error');

$page_title = "Ürün Yönetimi - Admin Panel";
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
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
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-gray-100">
    <!-- Admin Header -->
    <?php include 'includes/admin-header.php'; ?>
    
    <div class="flex">
        <!-- Sidebar -->
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Page Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Ürün Yönetimi</h1>
                    <p class="text-gray-600">Ürünleri görüntüleyin, düzenleyin ve yönetin</p>
                </div>
                <a href="product-add.php" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                    <i class="fas fa-plus mr-2"></i>Yeni Ürün Ekle
                </a>
            </div>
            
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
            
            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <form method="GET" class="flex flex-col lg:flex-row gap-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <input type="text" 
                               name="search" 
                               value="<?php echo htmlspecialchars($search ?? ''); ?>"
                               placeholder="Ürün ara..." 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="lg:w-64">
                        <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Tüm Kategoriler</option>
                            <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                        <i class="fas fa-search mr-2"></i>Ara
                    </button>
                    
                    <!-- Clear Button -->
                    <a href="products.php" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition duration-300 text-center">
                        <i class="fas fa-times mr-2"></i>Temizle
                    </a>
                </form>
            </div>
            
            <!-- Products Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">
                        Ürünler (<?php echo $total_products; ?>)
                    </h2>
                </div>
                
                <?php if (empty($products)): ?>
                <div class="p-8 text-center">
                    <i class="fas fa-box text-4xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-600 mb-2">Ürün Bulunamadı</h3>
                    <p class="text-gray-500 mb-6">
                        <?php if ($search || $category_id): ?>
                            Arama kriterlerinize uygun ürün bulunamadı.
                        <?php else: ?>
                            Henüz hiç ürün eklenmemiş.
                        <?php endif; ?>
                    </p>
                    <a href="product-add.php" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                        <i class="fas fa-plus mr-2"></i>İlk Ürünü Ekle
                    </a>
                </div>
                <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ürün</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fiyat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarih</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach($products as $product_item): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="../<?php echo htmlspecialchars($product_item['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($product_item['name']); ?>" 
                                             class="w-12 h-12 object-cover rounded-lg mr-4">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($product_item['name']); ?>
                                                <?php if ($product_item['featured']): ?>
                                                <span class="ml-2 bg-accent text-white text-xs px-2 py-1 rounded-full">Öne Çıkan</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                <?php echo htmlspecialchars(substr($product_item['short_description'], 0, 50)); ?>...
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($product_item['category_name'] ?? 'Kategori Yok'); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo number_format($product_item['price'], 2); ?> ₺
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <span class="px-2 py-1 text-xs rounded-full <?php echo $product_item['stock_quantity'] > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                        <?php echo $product_item['stock_quantity']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full <?php echo $product_item['status'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                        <?php echo $product_item['status'] ? 'Aktif' : 'Pasif'; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('d.m.Y', strtotime($product_item['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="product-edit.php?id=<?php echo $product_item['id']; ?>" 
                                           class="text-blue-600 hover:text-blue-900 transition duration-300"
                                           title="Düzenle">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="../product-detail.php?id=<?php echo $product_item['id']; ?>" 
                                           target="_blank"
                                           class="text-green-600 hover:text-green-900 transition duration-300"
                                           title="Görüntüle">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <button onclick="deleteProduct(<?php echo $product_item['id']; ?>, '<?php echo htmlspecialchars($product_item['name']); ?>')" 
                                                class="text-red-600 hover:text-red-900 transition duration-300"
                                                title="Sil">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Toplam <?php echo $pagination['total_items']; ?> üründen 
                            <?php echo (($pagination['current_page'] - 1) * $pagination['items_per_page']) + 1; ?>-<?php echo min($pagination['current_page'] * $pagination['items_per_page'], $pagination['total_items']); ?> arası gösteriliyor
                        </div>
                        
                        <div class="flex space-x-2">
                            <?php if ($pagination['has_prev']): ?>
                            <a href="?page=<?php echo $pagination['prev_page']; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>" 
                               class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-300">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $page - 2); $i <= min($pagination['total_pages'], $page + 2); $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>" 
                               class="px-3 py-2 border border-gray-300 rounded-lg transition duration-300 <?php echo $i == $page ? 'bg-primary text-white border-primary' : 'hover:bg-gray-50'; ?>">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>
                            
                            <?php if ($pagination['has_next']): ?>
                            <a href="?page=<?php echo $pagination['next_page']; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>" 
                               class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-300">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Ürünü Sil</h3>
            <p class="text-gray-600 mb-6">
                "<span id="product-name"></span>" ürününü silmek istediğinizden emin misiniz? 
                Bu işlem geri alınamaz.
            </p>
            <div class="flex space-x-4">
                <button onclick="closeDeleteModal()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-300">
                    İptal
                </button>
                <button onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-300">
                    Sil
                </button>
            </div>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="../assets/js/main.js"></script>
    <script>
        let deleteProductId = null;
        
        function deleteProduct(id, name) {
            deleteProductId = id;
            document.getElementById('product-name').textContent = name;
            document.getElementById('delete-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            deleteProductId = null;
        }
        
        function confirmDelete() {
            if (deleteProductId) {
                // CSRF token oluştur
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'product-delete.php';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = 'csrf_token';
                csrfInput.value = '<?php echo generateCSRFToken(); ?>';
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = deleteProductId;
                
                form.appendChild(csrfInput);
                form.appendChild(idInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // ESC tuşu ile modal kapatma
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
