<?php
require_once __DIR__ . '/../../classes/Product.php';
require_once __DIR__ . '/../../classes/Category.php';
require_once __DIR__ . '/../../classes/Contact.php';
?>
<nav class="w-64 bg-white shadow-lg min-h-screen">
    <div class="p-6">
        <!-- Navigation Menu -->
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="dashboard.php" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100'; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <!-- Products -->
            <li>
                <a href="products.php" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition duration-300 <?php echo in_array(basename($_SERVER['PHP_SELF']), ['products.php', 'product-add.php', 'product-edit.php']) ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100'; ?>">
                    <i class="fas fa-box"></i>
                    <span>Ürünler</span>
                </a>
            </li>
            
            <!-- Categories -->
            <li>
                <a href="categories.php" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition duration-300 <?php echo in_array(basename($_SERVER['PHP_SELF']), ['categories.php', 'category-add.php', 'category-edit.php']) ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100'; ?>">
                    <i class="fas fa-tags"></i>
                    <span>Kategoriler</span>
                </a>
            </li>
            
            <!-- Messages -->
            <li>
                <a href="messages.php" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100'; ?>">
                    <i class="fas fa-envelope"></i>
                    <span>Mesajlar</span>
                    <?php
                    $contact = new Contact();
                    $new_messages = $contact->getNewMessageCount();
                    if ($new_messages > 0):
                    ?>
                    <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-auto">
                        <?php echo $new_messages; ?>
                    </span>
                    <?php endif; ?>
                </a>
            </li>
            
            <!-- Slider -->
            <li>
                <a href="slider.php" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'slider.php' ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100'; ?>">
                    <i class="fas fa-images"></i>
                    <span>Slider</span>
                </a>
            </li>
            
            <!-- Settings -->
            <li>
                <a href="settings.php" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100'; ?>">
                    <i class="fas fa-cog"></i>
                    <span>Ayarlar</span>
                </a>
            </li>
        </ul>
        
        <!-- Divider -->
        <hr class="my-6 border-gray-200">
        
        <!-- Quick Stats -->
        <div class="space-y-4">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Hızlı İstatistikler</h3>
            
            <?php
            $product = new Product();
            $category = new Category();
            $contact = new Contact();
            
            $product_stats = $product->getStats();
            $contact_stats = $contact->getStats();
            ?>
            
            <div class="space-y-3">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-600">Toplam Ürün</span>
                    <span class="font-semibold text-gray-800"><?php echo $product_stats['total_products']; ?></span>
                </div>
                
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-600">Kategoriler</span>
                    <span class="font-semibold text-gray-800"><?php echo $category->getStats()['total_categories'] ?? ($product_stats['total_categories'] ?? 0); ?></span>
                </div>
                
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-600">Toplam Mesaj</span>
                    <span class="font-semibold text-gray-800"><?php echo $contact_stats['total_messages']; ?></span>
                </div>
                
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-600">Yeni Mesaj</span>
                    <span class="font-semibold text-red-600"><?php echo $contact_stats['new_messages']; ?></span>
                </div>
            </div>
        </div>
        
        <!-- Divider -->
        <hr class="my-6 border-gray-200">
        
        <!-- Quick Actions -->
        <div class="space-y-4">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Hızlı İşlemler</h3>
            
            <div class="space-y-2">
                <a href="product-add.php" class="block w-full bg-primary hover:bg-blue-700 text-white text-center py-2 px-4 rounded-lg text-sm font-medium transition duration-300">
                    <i class="fas fa-plus mr-2"></i>Yeni Ürün
                </a>
                
                <a href="category-add.php" class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-2 px-4 rounded-lg text-sm font-medium transition duration-300">
                    <i class="fas fa-tag mr-2"></i>Yeni Kategori
                </a>
                
                <a href="../index.php" target="_blank" class="block w-full bg-gray-600 hover:bg-gray-700 text-white text-center py-2 px-4 rounded-lg text-sm font-medium transition duration-300">
                    <i class="fas fa-external-link-alt mr-2"></i>Siteyi Görüntüle
                </a>
            </div>
        </div>
    </div>
</nav>
