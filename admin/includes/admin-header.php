<?php
require_once __DIR__ . '/../../classes/Contact.php';
require_once __DIR__ . '/../../includes/functions.php';
$contactHeader = new Contact();
$latestNotifications = $contactHeader->getAllMessages(1, 5, 'new');
$siteLogo = getSetting('site_logo');
?>
<header class="bg-white shadow-lg border-b">
    <div class="px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo and Title -->
            <div class="flex items-center space-x-4">
                <?php if (!empty($siteLogo)): ?>
                <img src="../<?php echo htmlspecialchars($siteLogo); ?>" alt="Logo" class="w-10 h-10 object-contain rounded-lg bg-white">
                <?php else: ?>
                <div class="bg-primary text-white w-10 h-10 rounded-lg flex items-center justify-center">
                    <i class="fas fa-volume-up"></i>
                </div>
                <?php endif; ?>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">AkustikPanel</h1>
                    <p class="text-sm text-gray-600">Admin Panel</p>
                </div>
            </div>
            
            <!-- User Menu -->
            <div class="flex items-center space-x-4">
                <!-- Notifications -->
                <div class="relative group">
                    <button class="text-gray-600 hover:text-primary transition duration-300">
                        <i class="fas fa-bell text-xl"></i>
                        <?php
                        $new_messages = $contactHeader->getNewMessageCount();
                        if ($new_messages > 0):
                        ?>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?php echo $new_messages; ?>
                        </span>
                        <?php endif; ?>
                    </button>
                    <!-- Notifications dropdown -->
                    <div class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                        <div class="p-3 border-b"><span class="text-sm font-semibold text-gray-700">Bildirimler</span></div>
                        <div class="max-h-80 overflow-y-auto">
                            <?php if (empty($latestNotifications)): ?>
                            <div class="p-4 text-sm text-gray-500">Yeni bildirim yok.</div>
                            <?php else: foreach ($latestNotifications as $notif): ?>
                            <a href="messages.php?status=new" class="block px-4 py-3 hover:bg-gray-50">
                                <div class="text-sm font-medium text-gray-800"><?php echo htmlspecialchars($notif['name']); ?></div>
                                <div class="text-xs text-gray-600 truncate"><?php echo htmlspecialchars($notif['subject'] ?: 'Yeni mesaj'); ?></div>
                                <div class="text-[11px] text-gray-400"><?php echo date('d.m.Y H:i', strtotime($notif['created_at'])); ?></div>
                            </a>
                            <?php endforeach; endif; ?>
                        </div>
                        <div class="p-3 border-t text-right">
                            <a href="messages.php?status=new" class="text-sm text-primary hover:text-blue-700">Tümünü gör →</a>
                        </div>
                    </div>
                </div>
                
                <!-- User Info -->
                <div class="flex items-center space-x-3">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
                        <p class="text-xs text-gray-600"><?php echo ucfirst($_SESSION['admin_role']); ?></p>
                    </div>
                    <div class="relative group">
                        <button class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300 transition duration-300">
                            <i class="fas fa-user text-gray-600"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                            <div class="py-2">
                                <a href="profile.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 transition duration-300">
                                    <i class="fas fa-user mr-2"></i>Profil
                                </a>
                                <a href="settings.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 transition duration-300">
                                    <i class="fas fa-cog mr-2"></i>Ayarlar
                                </a>
                                <hr class="my-2">
                                <a href="../index.php" target="_blank" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 transition duration-300">
                                    <i class="fas fa-external-link-alt mr-2"></i>Siteyi Görüntüle
                                </a>
                                <hr class="my-2">
                                <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-red-50 transition duration-300">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Çıkış Yap
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
