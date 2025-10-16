<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Security.php';

requireAdmin();

$db = Database::getInstance();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { redirect('slider.php'); }

$item = $db->fetch("SELECT * FROM slider WHERE id = ?", [$id]);
if (!$item) { setFlashMessage('error', 'Kayıt bulunamadı.'); redirect('slider.php'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrf_token)) { $errors[] = 'Güvenlik doğrulaması başarısız.'; }

    $title = trim($_POST['title'] ?? '');
    $subtitle = trim($_POST['subtitle'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $button_text = trim($_POST['button_text'] ?? '');
    $button_url = trim($_POST['button_url'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $image = $item['image'];

    if ($title === '') { $errors[] = 'Başlık zorunludur.'; }

    if (!empty($_FILES['image']['name'])) {
        if (!Security::validateFileUpload($_FILES['image'])) { $errors[] = 'Görsel geçersiz.'; }
        else {
            $filename = Security::generateSecureFilename($_FILES['image']['name']);
            $targetDir = '../uploads/slider/';
            if (!is_dir($targetDir)) { mkdir($targetDir, 0755, true); }
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $filename)) {
                $image = 'uploads/slider/' . $filename;
            } else { $errors[] = 'Görsel yüklenemedi.'; }
        }
    }

    if (!$errors) {
        try {
            $db->query("UPDATE slider SET title=?, subtitle=?, description=?, image=?, button_text=?, button_url=?, status=?, sort_order=?, updated_at=CURRENT_TIMESTAMP WHERE id=?", [
                $title, $subtitle, $description, $image, $button_text, $button_url, $status, $sort_order, $id
            ]);
            setFlashMessage('success', 'Kayıt güncellendi.');
            redirect('slider.php');
        } catch (Exception $e) {
            error_log('slider-edit error: ' . $e->getMessage());
            $errors[] = 'Kayıt güncellenirken hata oluştu.';
        }
    }
}

$page_title = 'Slider Düzenle - Admin Panel';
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
                <h1 class="text-3xl font-bold text-gray-800">Slider Düzenle</h1>
                <a href="slider.php" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold transition">Geri</a>
            </div>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-error mb-6"><ul class="list-disc pl-5"><?php foreach($errors as $err): ?><li><?php echo htmlspecialchars($err); ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-6 space-y-6">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
                        <input type="text" name="title" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['title']); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alt Başlık</label>
                        <input type="text" name="subtitle" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['subtitle']); ?>">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg"><?php echo htmlspecialchars($item['description']); ?></textarea>
                </div>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Görsel</label>
                        <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                        <?php if ($item['image']): ?><img src="../<?php echo htmlspecialchars($item['image']); ?>" class="mt-2 w-24 h-24 object-cover rounded"><?php endif; ?>
                        <p class="admin-hint mt-2">Önerilen boyut: 1600x600 px, JPG/WEBP. Büyük görseller için yatay oran önerilir.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
                        <label class="inline-flex items-center space-x-2"><input type="checkbox" name="status" <?php echo $item['status'] ? 'checked' : ''; ?>><span>Aktif</span></label>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sıra</label>
                        <input type="number" name="sort_order" value="<?php echo (int)$item['sort_order']; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Buton Metni</label>
                        <input type="text" name="button_text" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['button_text']); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Buton URL</label>
                        <input type="text" name="button_url" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['button_url']); ?>">
                    </div>
                </div>
                <div>
                    <button type="submit" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">Güncelle</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>


