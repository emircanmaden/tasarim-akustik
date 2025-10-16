<header class="bg-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <?php if (function_exists('isMaintenanceMode') && isMaintenanceMode()): ?>
            <div class="absolute left-0 right-0 -top-8 bg-yellow-100 text-yellow-900 text-center py-1 text-xs border-b border-yellow-300">
                Bakım modu aktif. Bazı fonksiyonlar geçici olarak devre dışı olabilir.
            </div>
            <?php endif; ?>
            <!-- Logo -->
            <div class="flex items-center">
                <a href="index.php" class="flex items-center space-x-3">
                    <?php $logo = getSetting('site_logo'); ?>
                    <?php if (!empty($logo)): ?>
                    <img src="<?php echo htmlspecialchars($logo); ?>" alt="Logo" class="w-12 h-12 object-contain rounded-lg bg-white">
                    <?php else: ?>
                    <div class="bg-primary text-white w-12 h-12 rounded-lg flex items-center justify-center">
                        <i class="fas fa-volume-up text-xl"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800"><?php echo htmlspecialchars(getSetting('site_title', 'AkustikPanel')); ?></h1>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars(getSetting('site_tagline', 'Ses Yalıtım Uzmanı')); ?></p>
                    </div>
                </a>
            </div>
            
            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-8">
                <a href="index.php" class="text-gray-700 hover:text-primary font-medium transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-primary' : ''; ?>">
                    Anasayfa
                </a>
                <div class="relative group">
                    <a href="products.php" class="text-gray-700 hover:text-primary font-medium transition duration-300 flex items-center <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'text-primary' : ''; ?>">
                        Ürünler
                        <i class="fas fa-chevron-down ml-1 text-xs"></i>
                    </a>
                    <!-- Dropdown Menu -->
                    <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <?php 
                        $categories = getCategories();
                        foreach($categories as $category): 
                        ?>
                        <a href="products.php?category=<?php echo $category['id']; ?>" 
                           class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-primary transition duration-300">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </a>
                        <?php endforeach; ?>
                        <a href="products.php" 
                           class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-primary transition duration-300 border-t">
                            Tüm Ürünler
                        </a>
                    </div>
                </div>
                <a href="contact.php" class="text-gray-700 hover:text-primary font-medium transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-primary' : ''; ?>">
                    İletişim
                </a>
            </nav>
            
            <!-- Contact Info -->
            <div class="hidden lg:flex items-center space-x-4 text-sm">
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-phone mr-2 text-primary"></i>
                    <span><?php echo htmlspecialchars(getSetting('contact_phone', '+90 (212) 555 0123')); ?></span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-envelope mr-2 text-primary"></i>
                    <span><?php echo htmlspecialchars(getSetting('contact_email', 'info@akustikpanel.com')); ?></span>
                </div>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-gray-700 hover:text-primary transition duration-300">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
        
        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="md:hidden hidden border-t border-gray-200 py-4">
            <nav class="flex flex-col space-y-4">
                <a href="index.php" class="text-gray-700 hover:text-primary font-medium transition duration-300 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-primary' : ''; ?>">
                    Anasayfa
                </a>
                <div>
                    <a href="products.php" class="text-gray-700 hover:text-primary font-medium transition duration-300 py-2 flex items-center justify-between <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'text-primary' : ''; ?>">
                        Ürünler
                        <i class="fas fa-chevron-down text-xs"></i>
                    </a>
                    <div class="ml-4 mt-2 space-y-2">
                        <?php foreach($categories as $category): ?>
                        <a href="products.php?category=<?php echo $category['id']; ?>" 
                           class="block text-gray-600 hover:text-primary transition duration-300 py-1">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="contact.php" class="text-gray-700 hover:text-primary font-medium transition duration-300 py-2 <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-primary' : ''; ?>">
                    İletişim
                </a>
            </nav>
            
            <!-- Mobile Contact Info -->
            <div class="mt-6 pt-4 border-t border-gray-200 space-y-2">
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-phone mr-3 text-primary"></i>
                    <span><?php echo htmlspecialchars(getSetting('contact_phone', '+90 (212) 555 0123')); ?></span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-envelope mr-3 text-primary"></i>
                    <span><?php echo htmlspecialchars(getSetting('contact_email', 'info@akustikpanel.com')); ?></span>
                </div>
            </div>
        </div>
    </div>
</header>
