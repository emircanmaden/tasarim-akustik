<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Category.php';
require_once '../classes/Security.php';

requireAdmin();

$category = new Category();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { redirect('categories.php'); }

$item = $category->getById($id);
if (!$item) { setFlashMessage('error', 'Kategori bulunamadı.'); redirect('categories.php'); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrf_token)) { $errors[] = 'Güvenlik doğrulaması başarısız.'; }

    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $image = $item['image'];

    if ($name === '') { $errors[] = 'Kategori adı zorunludur.'; }
    if ($slug === '') { $slug = createSlug($name); } else { $slug = createSlug($slug); }

    if (!empty($_FILES['image']['name'])) {
        if (!Security::validateFileUpload($_FILES['image'])) {
            $errors[] = 'Görsel geçersiz.';
        } else {
            $filename = Security::generateSecureFilename($_FILES['image']['name']);
            $targetDir = '../uploads/categories/';
            if (!is_dir($targetDir)) { mkdir($targetDir, 0755, true); }
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $filename)) {
                $image = 'uploads/categories/' . $filename;
            } else {
                $errors[] = 'Görsel yüklenemedi.';
            }
        }
    }

    if (!$errors) {
        try {
            $category->update($id, [
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'image' => $image,
                'status' => $status,
                'sort_order' => $sort_order,
            ]);
            setFlashMessage('success', 'Kategori güncellendi.');
            redirect('categories.php');
        } catch (Exception $e) {
            error_log('category-edit error: ' . $e->getMessage());
            $errors[] = 'Kategori güncellenirken hata oluştu.';
        }
    }
}

$page_title = 'Kategori Düzenle - Admin Panel';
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
                <h1 class="text-3xl font-bold text-gray-800">Kategori Düzenle</h1>
                <a href="categories.php" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold transition">Geri</a>
            </div>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-error mb-6">
                <ul class="list-disc pl-5">
                    <?php foreach ($errors as $err): ?><li><?php echo htmlspecialchars($err); ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-6 space-y-6">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ad</label>
                        <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['name']); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                        <input type="text" name="slug" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['slug']); ?>">
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
                        <label class="inline-flex items-center space-x-2"><input type="checkbox" name="status" <?php echo $item['status'] ? 'checked' : ''; ?>><span>Aktif</span></label>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sıra</label>
                        <input type="number" name="sort_order" value="<?php echo (int)$item['sort_order']; ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Görsel</label>
                        <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                        <?php if ($item['image']): ?><img src="../<?php echo htmlspecialchars($item['image']); ?>" class="mt-2 w-24 h-24 object-cover rounded"><?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg"><?php echo htmlspecialchars($item['description']); ?></textarea>
                </div>

                <div>
                    <button type="submit" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">Güncelle</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>


