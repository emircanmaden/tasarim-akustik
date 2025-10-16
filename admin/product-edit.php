<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Product.php';
require_once '../classes/Category.php';
require_once '../classes/Security.php';

requireAdmin();

$product = new Product();
$category = new Category();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { redirect('products.php'); }

$item = $product->getById($id);
if (!$item) { setFlashMessage('error', 'Ürün bulunamadı.'); redirect('products.php'); }

$categories = $category->getActive();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrf_token)) {
        $errors[] = 'Güvenlik doğrulaması başarısız.';
    }

    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $short_description = trim($_POST['short_description'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = isset($_POST['status']) ? 1 : 0;
    $stock_quantity = (int)($_POST['stock_quantity'] ?? 0);
    $meta_title = trim($_POST['meta_title'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $meta_keywords = trim($_POST['meta_keywords'] ?? '');
    // Arrays from repeatable inputs
    $spec_keys = isset($_POST['spec_key']) && is_array($_POST['spec_key']) ? $_POST['spec_key'] : [];
    $spec_values = isset($_POST['spec_value']) && is_array($_POST['spec_value']) ? $_POST['spec_value'] : [];
    $specifications_arr = [];
    foreach ($spec_keys as $i => $k) {
        $k = trim((string)$k);
        $v = isset($spec_values[$i]) ? trim((string)$spec_values[$i]) : '';
        if ($k !== '') { $specifications_arr[$k] = $v; }
    }

    $faq_q = isset($_POST['faq_q']) && is_array($_POST['faq_q']) ? $_POST['faq_q'] : [];
    $faq_a = isset($_POST['faq_a']) && is_array($_POST['faq_a']) ? $_POST['faq_a'] : [];
    $faqs_arr = [];
    foreach ($faq_q as $i => $q) {
        $q = trim((string)$q);
        $a = isset($faq_a[$i]) ? trim((string)$faq_a[$i]) : '';
        if ($q !== '' || $a !== '') { $faqs_arr[] = ['q' => $q, 'a' => $a]; }
    }

    $gallery_urls = isset($_POST['gallery_url']) && is_array($_POST['gallery_url']) ? $_POST['gallery_url'] : [];
    $gallery_arr = [];
    foreach ($gallery_urls as $url) {
        $u = trim((string)$url);
        if ($u !== '') { $gallery_arr[] = $u; }
    }
    // Çoklu galeri yüklemeleri
    if (!empty($_FILES['gallery_files']['name']) && is_array($_FILES['gallery_files']['name'])) {
        $count = count($_FILES['gallery_files']['name']);
        $targetDir = '../uploads/products/';
        if (!is_dir($targetDir)) { mkdir($targetDir, 0755, true); }
        for ($i = 0; $i < $count; $i++) {
            if (($_FILES['gallery_files']['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK && !empty($_FILES['gallery_files']['name'][$i])) {
                $file = [
                    'name' => $_FILES['gallery_files']['name'][$i],
                    'type' => $_FILES['gallery_files']['type'][$i] ?? '',
                    'tmp_name' => $_FILES['gallery_files']['tmp_name'][$i] ?? '',
                    'error' => $_FILES['gallery_files']['error'][$i] ?? 0,
                    'size' => $_FILES['gallery_files']['size'][$i] ?? 0,
                ];
                if (Security::validateFileUpload($file)) {
                    $filename = Security::generateSecureFilename($file['name']);
                    if (move_uploaded_file($file['tmp_name'], $targetDir . $filename)) {
                        $gallery_arr[] = 'uploads/products/' . $filename;
                    }
                }
            }
        }
    }

    if ($name === '') { $errors[] = 'Ürün adı zorunludur.'; }
    if ($price <= 0) { $errors[] = 'Fiyat pozitif olmalıdır.'; }

    // Slug üret
    if ($slug === '') {
        $slug = $product->generateSlug($name, $id);
    } else {
        $slug = createSlug($slug);
    }

    // Kapak görseli
    $imageFilename = $item['image'];
    if (!empty($_FILES['image']['name'])) {
        if (!Security::validateFileUpload($_FILES['image'])) {
            $errors[] = 'Görsel geçersiz.';
        } else {
            $filename = Security::generateSecureFilename($_FILES['image']['name']);
            $targetDir = '../uploads/products/';
            if (!is_dir($targetDir)) { mkdir($targetDir, 0755, true); }
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $filename)) {
                $imageFilename = 'uploads/products/' . $filename;
            } else {
                $errors[] = 'Görsel yüklenemedi.';
            }
        }
    }

    if (!$errors) {
        try {
            $data = [
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'short_description' => $short_description,
                'price' => $price,
                'category_id' => $category_id,
                'image' => $imageFilename,
                'gallery' => $gallery_arr,
                'specifications' => $specifications_arr ?: (json_decode($item['specifications'] ?? '[]', true) ?: []),
                'faqs' => $faqs_arr ?: (json_decode($item['faqs'] ?? '[]', true) ?: []),
                'featured' => $featured,
                'status' => $status,
                'stock_quantity' => $stock_quantity,
                'meta_title' => $meta_title,
                'meta_description' => $meta_description,
                'meta_keywords' => $meta_keywords,
            ];
            $product->update($id, $data);
            setFlashMessage('success', 'Ürün güncellendi.');
            redirect('products.php');
        } catch (Exception $e) {
            error_log('product-edit error: ' . $e->getMessage());
            $errors[] = 'Ürün güncellenirken hata oluştu.';
        }
    }
}

$page_title = 'Ürün Düzenle - Admin Panel';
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
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: '#1e40af' } } } }
    </script>
</head>
<body class="bg-gray-100">
    <?php include 'includes/admin-header.php'; ?>
    <div class="flex">
        <?php include 'includes/admin-sidebar.php'; ?>
        <div class="flex-1 p-8">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Ürün Düzenle</h1>
                <a href="products.php" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold transition">Geri</a>
            </div>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-error mb-6">
                <ul class="list-disc pl-5">
                    <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-6 space-y-6">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Adı</label>
                        <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['name']); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                        <input type="text" name="slug" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['slug']); ?>">
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fiyat</label>
                        <input type="number" step="0.01" min="0" name="price" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['price']); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select name="category_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <option value="">Seçiniz</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($item['category_id'] == $cat['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                        <input type="number" min="0" name="stock_quantity" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo (int)$item['stock_quantity']; ?>">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kısa Açıklama</label>
                        <input type="text" name="short_description" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['short_description']); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kapak Görseli</label>
                        <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                        <?php if ($item['image']): ?>
                        <img src="../<?php echo htmlspecialchars($item['image']); ?>" alt="" class="mt-2 w-24 h-24 object-cover rounded">
                        <?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Detaylı Açıklama</label>
                    <textarea name="description" rows="6" class="w-full px-4 py-3 border border-gray-300 rounded-lg"><?php echo htmlspecialchars($item['description']); ?></textarea>
                </div>

                <?php 
                    $existing_specs = json_decode($item['specifications'] ?? '[]', true) ?: [];
                    $existing_faqs = json_decode($item['faqs'] ?? '[]', true) ?: [];
                    $existing_gallery = json_decode($item['gallery'] ?? '[]', true) ?: [];
                ?>

                <div class="bg-white rounded-lg border p-4">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-semibold text-gray-800">Teknik Özellikler</label>
                        <button type="button" class="text-sm text-primary" onclick="addSpecRow()">+ Özellik Ekle</button>
                    </div>
                    <div id="spec-list" class="space-y-2">
                        <?php if (!empty($existing_specs)): foreach($existing_specs as $k=>$v): ?>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="spec_key[]" class="w-full px-3 py-2 border rounded" value="<?php echo htmlspecialchars($k); ?>">
                            <div class="flex gap-2">
                                <input type="text" name="spec_value[]" class="w-full px-3 py-2 border rounded" value="<?php echo htmlspecialchars($v); ?>">
                                <button type="button" class="px-3 py-2 border rounded" onclick="this.parentNode.parentNode.remove()">Sil</button>
                            </div>
                        </div>
                        <?php endforeach; else: ?>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="spec_key[]" class="w-full px-3 py-2 border rounded" placeholder="Örn: Boyut">
                            <div class="flex gap-2">
                                <input type="text" name="spec_value[]" class="w-full px-3 py-2 border rounded" placeholder="Örn: 60x60 cm">
                                <button type="button" class="px-3 py-2 border rounded" onclick="this.parentNode.parentNode.remove()">Sil</button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-white rounded-lg border p-4">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-semibold text-gray-800">SSS</label>
                        <button type="button" class="text-sm text-primary" onclick="addFaqRow()">+ Soru Ekle</button>
                    </div>
                    <div id="faq-list" class="space-y-2">
                        <?php if (!empty($existing_faqs)): foreach($existing_faqs as $f): ?>
                        <div class="space-y-2 border rounded p-2">
                            <input type="text" name="faq_q[]" class="w-full px-3 py-2 border rounded" value="<?php echo htmlspecialchars($f['q'] ?? ''); ?>" placeholder="Soru">
                            <textarea name="faq_a[]" rows="2" class="w-full px-3 py-2 border rounded" placeholder="Cevap"><?php echo htmlspecialchars($f['a'] ?? ''); ?></textarea>
                            <div class="text-right">
                                <button type="button" class="px-3 py-2 border rounded" onclick="this.closest('.border').remove()">Sil</button>
                            </div>
                        </div>
                        <?php endforeach; else: ?>
                        <div class="space-y-2 border rounded p-2">
                            <input type="text" name="faq_q[]" class="w-full px-3 py-2 border rounded" placeholder="Soru">
                            <textarea name="faq_a[]" rows="2" class="w-full px-3 py-2 border rounded" placeholder="Cevap"></textarea>
                            <div class="text-right">
                                <button type="button" class="px-3 py-2 border rounded" onclick="this.closest('.border').remove()">Sil</button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-white rounded-lg border p-4">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-semibold text-gray-800">Galeri Görselleri</label>
                        <button type="button" class="text-sm text-primary" onclick="addGalleryRow()">+ Görsel Ekle</button>
                    </div>
                    <div id="gallery-list" class="space-y-2">
                        <?php if (!empty($existing_gallery)): foreach($existing_gallery as $g): ?>
                        <div class="flex gap-2">
                            <input type="text" name="gallery_url[]" class="w-full px-3 py-2 border rounded" value="<?php echo htmlspecialchars($g); ?>">
                            <button type="button" class="px-3 py-2 border rounded" onclick="this.parentNode.remove()">Sil</button>
                        </div>
                        <?php endforeach; else: ?>
                        <div class="flex gap-2">
                            <input type="text" name="gallery_url[]" class="w-full px-3 py-2 border rounded" placeholder="uploads/products/img1.jpg">
                            <button type="button" class="px-3 py-2 border rounded" onclick="this.parentNode.remove()">Sil</button>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="mt-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Galeri Yükle (çoklu)</label>
                        <input type="file" name="gallery_files[]" multiple accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white">
                        <p class="text-xs text-gray-500 mt-1">Birden fazla görsel seçebilirsiniz.</p>
                    </div>
                </div>

                <script>
                    function addSpecRow() {
                        var c = document.createElement('div');
                        c.className = 'grid grid-cols-2 gap-2';
                        c.innerHTML = '<input type="text" name="spec_key[]" class="w-full px-3 py-2 border rounded" placeholder="Örn: Renk">' +
                                      '<div class="flex gap-2">' +
                                      '<input type="text" name="spec_value[]" class="w-full px-3 py-2 border rounded" placeholder="Örn: Beyaz">' +
                                      '<button type="button" class="px-3 py-2 border rounded" onclick="this.parentNode.parentNode.remove()">Sil</button>' +
                                      '</div>';
                        document.getElementById('spec-list').appendChild(c);
                    }
                    function addFaqRow() {
                        var c = document.createElement('div');
                        c.className = 'space-y-2 border rounded p-2';
                        c.innerHTML = '<input type="text" name="faq_q[]" class="w-full px-3 py-2 border rounded" placeholder="Soru">' +
                                      '<textarea name="faq_a[]" rows="2" class="w-full px-3 py-2 border rounded" placeholder="Cevap"></textarea>' +
                                      '<div class="text-right"><button type="button" class="px-3 py-2 border rounded" onclick="this.closest(\'.border\').remove()">Sil</button></div>';
                        document.getElementById('faq-list').appendChild(c);
                    }
                    function addGalleryRow() {
                        var c = document.createElement('div');
                        c.className = 'flex gap-2';
                        c.innerHTML = '<input type="text" name="gallery_url[]" class="w-full px-3 py-2 border rounded" placeholder="uploads/products/img2.jpg">' +
                                      '<button type="button" class="px-3 py-2 border rounded" onclick="this.parentNode.remove()">Sil</button>';
                        document.getElementById('gallery-list').appendChild(c);
                    }
                </script>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="flex items-center space-x-6">
                        <label class="inline-flex items-center space-x-2"><input type="checkbox" name="featured" <?php echo $item['featured'] ? 'checked' : ''; ?>><span>Öne Çıkan</span></label>
                        <label class="inline-flex items-center space-x-2"><input type="checkbox" name="status" <?php echo $item['status'] ? 'checked' : ''; ?>><span>Aktif</span></label>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Meta Başlık</label>
                        <input type="text" name="meta_title" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['meta_title']); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Meta Açıklama</label>
                        <input type="text" name="meta_description" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['meta_description']); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Meta Anahtar Kelimeler</label>
                        <input type="text" name="meta_keywords" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($item['meta_keywords']); ?>">
                    </div>
                </div>

                <div>
                    <button type="submit" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">Güncelle</button>
                </div>
            </form>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>


