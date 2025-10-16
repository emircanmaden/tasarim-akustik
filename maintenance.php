<?php
require_once 'includes/functions.php';

// Check if maintenance mode is enabled
$maintenanceMode = getSetting('maintenance_mode', 0);
if (!$maintenanceMode) {
    // If maintenance mode is off, redirect to homepage
    header('Location: index.php');
    exit;
}

// Allow admin access even in maintenance mode
session_start();
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    // Admin is logged in, allow access to admin panel
    if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false) {
        // This is an admin request, let it pass through
        return;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakım Modu - <?php echo getSetting('site_title', 'AkustikPanel'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .maintenance-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
</head>
<body class="maintenance-bg min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-2xl shadow-2xl p-8 text-center">
            <!-- Logo -->
            <div class="mb-8">
                <?php 
                $siteLogo = getSetting('site_logo');
                if (!empty($siteLogo)): 
                ?>
                <img src="<?php echo htmlspecialchars($siteLogo); ?>" alt="Logo" class="w-20 h-20 mx-auto object-contain mb-4">
                <?php else: ?>
                <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-volume-up text-white text-2xl"></i>
                </div>
                <?php endif; ?>
                <h1 class="text-3xl font-bold text-gray-800"><?php echo getSetting('site_title', 'AkustikPanel'); ?></h1>
            </div>

            <!-- Maintenance Icon -->
            <div class="mb-6">
                <div class="w-24 h-24 bg-yellow-100 rounded-full flex items-center justify-center mx-auto pulse-animation">
                    <i class="fas fa-tools text-yellow-600 text-3xl"></i>
                </div>
            </div>

            <!-- Message -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Bakım Modu</h2>
                <p class="text-gray-600 leading-relaxed">
                    Sitemiz şu anda bakım çalışmaları nedeniyle geçici olarak hizmet dışıdır. 
                    En kısa sürede hizmetinize geri döneceğiz.
                </p>
            </div>

            <!-- Contact Info -->
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h3 class="font-semibold text-gray-800 mb-3">Acil Durum İletişim</h3>
                <div class="space-y-2 text-sm text-gray-600">
                    <?php if (getSetting('contact_phone')): ?>
                    <div class="flex items-center justify-center">
                        <i class="fas fa-phone w-4 mr-2"></i>
                        <a href="tel:<?php echo htmlspecialchars(getSetting('contact_phone')); ?>" class="hover:text-blue-600">
                            <?php echo htmlspecialchars(getSetting('contact_phone')); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                    <?php if (getSetting('contact_email')): ?>
                    <div class="flex items-center justify-center">
                        <i class="fas fa-envelope w-4 mr-2"></i>
                        <a href="mailto:<?php echo htmlspecialchars(getSetting('contact_email')); ?>" class="hover:text-blue-600">
                            <?php echo htmlspecialchars(getSetting('contact_email')); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Refresh Button -->
            <button onclick="location.reload()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                <i class="fas fa-refresh mr-2"></i>
                Sayfayı Yenile
            </button>

            <!-- Admin Login Link -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <a href="admin/login.php" class="text-sm text-gray-500 hover:text-blue-600">
                    <i class="fas fa-user-shield mr-1"></i>
                    Admin Girişi
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 text-white text-sm opacity-75">
            <p>&copy; <?php echo date('Y'); ?> <?php echo getSetting('site_title', 'AkustikPanel'); ?>. Tüm hakları saklıdır.</p>
        </div>
    </div>

    <!-- Auto refresh every 30 seconds -->
    <script>
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
