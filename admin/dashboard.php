<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Product.php';
require_once '../classes/Category.php';
require_once '../classes/Contact.php';

// Admin giriş kontrolü
requireAdmin();

// İstatistikleri çek
$product = new Product();
$category = new Category();
$contact = new Contact();

$product_stats = $product->getStats();
$category_stats = $category->getStats();
$contact_stats = $contact->getStats();

// Son mesajları çek
$recent_messages = $contact->getAllMessages(1, 5);

// Son ürünleri çek
$db = Database::getInstance();
$recent_products = $db->fetchAll("SELECT * FROM products WHERE status = 1 ORDER BY created_at DESC LIMIT 5");

$page_title = "Dashboard - Admin Panel";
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
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-gray-600">Hoş geldiniz, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Products -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Toplam Ürün</p>
                            <p class="text-3xl font-bold text-gray-800"><?php echo $product_stats['total_products']; ?></p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-box text-blue-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="products.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Ürünleri Görüntüle →
                        </a>
                    </div>
                </div>
                
                <!-- Categories -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Kategoriler</p>
                            <p class="text-3xl font-bold text-gray-800"><?php echo $category_stats['total_categories']; ?></p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-tags text-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="categories.php" class="text-green-600 hover:text-green-800 text-sm font-medium">
                            Kategorileri Görüntüle →
                        </a>
                    </div>
                </div>
                
                <!-- Messages -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Toplam Mesaj</p>
                            <p class="text-3xl font-bold text-gray-800"><?php echo $contact_stats['total_messages']; ?></p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <i class="fas fa-envelope text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="messages.php" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">
                            Mesajları Görüntüle →
                        </a>
                    </div>
                </div>
                
                <!-- New Messages -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Yeni Mesaj</p>
                            <p class="text-3xl font-bold text-gray-800"><?php echo $contact_stats['new_messages']; ?></p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-full">
                            <i class="fas fa-bell text-red-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="messages.php?status=new" class="text-red-600 hover:text-red-800 text-sm font-medium">
                            Yeni Mesajları Görüntüle →
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="grid lg:grid-cols-2 gap-8">
                <!-- Recent Messages -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Son Mesajlar</h2>
                        <a href="messages.php" class="text-primary hover:text-blue-700 text-sm font-medium">
                            Tümünü Görüntüle
                        </a>
                    </div>
                    
                    <?php if (empty($recent_messages)): ?>
                    <p class="text-gray-500 text-center py-4">Henüz mesaj bulunmuyor.</p>
                    <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach($recent_messages as $message): ?>
                        <div class="border-l-4 border-primary pl-4 py-2">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($message['name']); ?></h3>
                                <span class="text-sm text-gray-500">
                                    <?php echo date('d.m.Y H:i', strtotime($message['created_at'])); ?>
                                </span>
                            </div>
                            <p class="text-gray-600 text-sm">
                                <?php echo htmlspecialchars(substr($message['message'], 0, 100)); ?>
                                <?php if (strlen($message['message']) > 100): ?>...<?php endif; ?>
                            </p>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-xs text-gray-500"><?php echo htmlspecialchars($message['email']); ?></span>
                                <span class="px-2 py-1 text-xs rounded-full 
                                    <?php echo $message['status'] == 'new' ? 'bg-red-100 text-red-800' : 
                                              ($message['status'] == 'read' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'); ?>">
                                    <?php echo $message['status'] == 'new' ? 'Yeni' : 
                                              ($message['status'] == 'read' ? 'Okundu' : 'Yanıtlandı'); ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Recent Products -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Son Ürünler</h2>
                        <a href="products.php" class="text-primary hover:text-blue-700 text-sm font-medium">
                            Tümünü Görüntüle
                        </a>
                    </div>
                    
                    <?php if (empty($recent_products)): ?>
                    <p class="text-gray-500 text-center py-4">Henüz ürün bulunmuyor.</p>
                    <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach($recent_products as $product_item): ?>
                        <div class="flex items-center space-x-4">
                            <img src="../<?php echo htmlspecialchars($product_item['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product_item['name']); ?>" 
                                 class="w-16 h-16 object-cover rounded-lg">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($product_item['name']); ?></h3>
                                <p class="text-gray-600 text-sm">
                                    <?php echo number_format($product_item['price'], 2); ?> ₺
                                </p>
                                <p class="text-xs text-gray-500">
                                    <?php echo date('d.m.Y', strtotime($product_item['created_at'])); ?>
                                </p>
                            </div>
                            <div class="flex space-x-2">
                                <a href="product-edit.php?id=<?php echo $product_item['id']; ?>" 
                                   class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="../product-detail.php?id=<?php echo $product_item['id']; ?>" 
                                   target="_blank"
                                   class="text-green-600 hover:text-green-800">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Hızlı İşlemler</h2>
                <div class="grid md:grid-cols-3 gap-4">
                    <a href="product-add.php" class="bg-primary hover:bg-blue-700 text-white p-4 rounded-lg text-center transition duration-300">
                        <i class="fas fa-plus text-2xl mb-2"></i>
                        <p class="font-semibold">Yeni Ürün Ekle</p>
                    </a>
                    <a href="category-add.php" class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-lg text-center transition duration-300">
                        <i class="fas fa-tag text-2xl mb-2"></i>
                        <p class="font-semibold">Yeni Kategori Ekle</p>
                    </a>
                    <a href="messages.php" class="bg-yellow-600 hover:bg-yellow-700 text-white p-4 rounded-lg text-center transition duration-300">
                        <i class="fas fa-envelope text-2xl mb-2"></i>
                        <p class="font-semibold">Mesajları Kontrol Et</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="../assets/js/main.js"></script>
</body>
</html>
