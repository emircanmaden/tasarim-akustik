<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Security.php';

requireAdmin();

$db = Database::getInstance();
$success_message = getFlashMessage('success');
$error_message = getFlashMessage('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrf_token)) {
        setFlashMessage('error', 'Güvenlik doğrulaması başarısız.');
        redirect('settings.php');
    }

    try {
        $db->beginTransaction();
        // Clean Google Maps Embed URL if provided as iframe or full URL
        if (isset($_POST['settings']['google_maps_embed'])) {
            $raw = trim((string)$_POST['settings']['google_maps_embed']);
            $clean = $raw;
            // If user pasted an iframe, extract src
            if (stripos($raw, '<iframe') !== false) {
                if (preg_match('/src\s*=\s*"([^"]+)"/i', $raw, $m)) {
                    $clean = $m[1];
                } elseif (preg_match("/src\s*=\s*'([^']+)'/i", $raw, $m)) {
                    $clean = $m[1];
                }
            }
            // Only allow Google Maps embed endpoint
            if (stripos($clean, 'https://www.google.com/maps/embed') === 0 || stripos($clean, 'http://www.google.com/maps/embed') === 0) {
                // Normalize to https and trim spaces
                $clean = preg_replace('/^http:\/\//i', 'https://', $clean);
                // Remove any HTML entities and dangerous chars
                $clean = filter_var($clean, FILTER_SANITIZE_URL);
            } else {
                // If not valid, blank it to avoid storing unwanted content
                $clean = '';
            }
            $_POST['settings']['google_maps_embed'] = $clean;
        }
        foreach ($_POST['settings'] as $key => $value) {
            $db->query(
                "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = CURRENT_TIMESTAMP",
                [$key, trim($value)]
            );
        }

        // Logo upload
        if (!empty($_FILES['site_logo_file']['name'])) {
            if (Security::validateFileUpload($_FILES['site_logo_file'], ['image/png','image/webp','image/jpeg'])) {
                $filename = Security::generateSecureFilename($_FILES['site_logo_file']['name']);
                $targetDir = '../uploads/site/';
                if (!is_dir($targetDir)) { mkdir($targetDir, 0755, true); }
                if (move_uploaded_file($_FILES['site_logo_file']['tmp_name'], $targetDir . $filename)) {
                    $publicPath = 'uploads/site/' . $filename;
                    $db->query("INSERT INTO settings (setting_key, setting_value) VALUES ('site_logo', ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value), updated_at=CURRENT_TIMESTAMP", [$publicPath]);
                } else {
                    throw new Exception('Logo yüklenemedi.');
                }
            } else {
                throw new Exception('Geçersiz logo dosyası.');
            }
        }
        $db->commit();
        setFlashMessage('success', 'Ayarlar kaydedildi.');
        redirect('settings.php');
    } catch (Exception $e) {
        $db->rollback();
        error_log('settings save error: ' . $e->getMessage());
        setFlashMessage('error', 'Ayarlar kaydedilemedi.');
        redirect('settings.php');
    }
}

$settings = $db->fetchAll("SELECT * FROM settings ORDER BY setting_key ASC");
$settingsByKey = [];
foreach ($settings as $s) { $settingsByKey[$s['setting_key']] = $s; }

$page_title = 'Ayarlar - Admin Panel';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1e40af'}}}}</script>
</head>
<body class="bg-gray-100">
    <?php include 'includes/admin-header.php'; ?>
    <div class="flex">
        <?php include 'includes/admin-sidebar.php'; ?>
        <div class="flex-1 p-8">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Ayarlar</h1>
            </div>

            <?php if ($success_message): ?><div class="alert alert-success mb-6"><?php echo htmlspecialchars($success_message); ?></div><?php endif; ?>
            <?php if ($error_message): ?><div class="alert alert-error mb-6"><?php echo htmlspecialchars($error_message); ?></div><?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-6 space-y-6">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Site Başlığı</label>
                        <input type="text" name="settings[site_title]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['site_title']['setting_value'] ?? ''); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Site Açıklaması</label>
                        <input type="text" name="settings[site_description]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['site_description']['setting_value'] ?? ''); ?>">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                        <input type="file" name="site_logo_file" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                        <p class="admin-hint mt-2">Önerilen: 200x200 px PNG veya WEBP (şeffaf arkaplan önerilir)</p>
                        <?php if (!empty($settingsByKey['site_logo']['setting_value'])): ?>
                        <img src="<?php echo htmlspecialchars($settingsByKey['site_logo']['setting_value']); ?>" class="mt-2 w-16 h-16 object-contain rounded bg-white">
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Slogan</label>
                        <input type="text" name="settings[site_tagline]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['site_tagline']['setting_value'] ?? 'Ses Yalıtım Uzmanı'); ?>">
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">İletişim Email</label>
                        <input type="email" name="settings[contact_email]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['contact_email']['setting_value'] ?? ''); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
                        <input type="text" name="settings[contact_phone]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['contact_phone']['setting_value'] ?? ''); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Adres</label>
                        <input type="text" name="settings[contact_address]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['contact_address']['setting_value'] ?? ''); ?>">
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sayfa Başına Ürün</label>
                        <input type="number" name="settings[products_per_page]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['products_per_page']['setting_value'] ?? '12'); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Öne Çıkan Ürün Sayısı</label>
                        <input type="number" name="settings[featured_products_count]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['featured_products_count']['setting_value'] ?? '6'); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
                        <input type="url" name="settings[social_facebook]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['social_facebook']['setting_value'] ?? ''); ?>" placeholder="https://facebook.com/...">
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                        <input type="url" name="settings[social_instagram]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['social_instagram']['setting_value'] ?? ''); ?>" placeholder="https://instagram.com/...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">LinkedIn</label>
                        <input type="url" name="settings[social_linkedin]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['social_linkedin']['setting_value'] ?? ''); ?>" placeholder="https://linkedin.com/company/...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">YouTube</label>
                        <input type="url" name="settings[social_youtube]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['social_youtube']['setting_value'] ?? ''); ?>" placeholder="https://youtube.com/@...">
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Google Maps Embed (URL veya iframe)</label>
                        <input type="text" name="settings[google_maps_embed]" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($settingsByKey['google_maps_embed']['setting_value'] ?? ''); ?>" placeholder="iframe veya https://www.google.com/maps/embed?pb=...">
                        <p class="text-xs text-gray-500 mt-1">Google Maps'ten "Haritayı paylaş" > "HTML'yi yerleştir" ile alınan URL</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bakım Modu</label>
                        <select name="settings[maintenance_mode]" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <?php $m = (int)($settingsByKey['maintenance_mode']['setting_value'] ?? 0); ?>
                            <option value="0" <?php echo !$m ? 'selected' : ''; ?>>Kapalı</option>
                            <option value="1" <?php echo $m ? 'selected' : ''; ?>>Açık</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">İletişim Formu</label>
                        <select name="settings[enable_contact_form]" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <?php $v = (int)($settingsByKey['enable_contact_form']['setting_value'] ?? 1); ?>
                            <option value="1" <?php echo $v ? 'selected' : ''; ?>>Açık</option>
                            <option value="0" <?php echo !$v ? 'selected' : ''; ?>>Kapalı</option>
                        </select>
                    </div>
                </div>

                <div>
                    <button type="submit" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>


