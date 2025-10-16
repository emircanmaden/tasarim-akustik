<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Category.php';
require_once '../classes/Security.php';

requireAdmin();

$category = new Category();
$categories = $category->getAll();

$success_message = getFlashMessage('success');
$error_message = getFlashMessage('error');

$page_title = 'Kategoriler - Admin Panel';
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
                <h1 class="text-3xl font-bold text-gray-800">Kategoriler</h1>
                <a href="category-add.php" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">Yeni Kategori</a>
            </div>

            <?php if ($success_message): ?>
            <div class="alert alert-success mb-6"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            <?php if ($error_message): ?>
            <div class="alert alert-error mb-6"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">Tüm Kategoriler</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ad</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sıra</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($categories)): ?>
                            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Kategori bulunamadı.</td></tr>
                            <?php else: foreach ($categories as $cat): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($cat['name']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($cat['slug']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full <?php echo $cat['status'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>"><?php echo $cat['status'] ? 'Aktif' : 'Pasif'; ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo (int)$cat['sort_order']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="category-edit.php?id=<?php echo $cat['id']; ?>" class="text-blue-600 hover:text-blue-900"><i class="fas fa-edit"></i></a>
                                        <button onclick="deleteCategory(<?php echo $cat['id']; ?>, '<?php echo htmlspecialchars($cat['name']); ?>')" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Kategoriyi Sil</h3>
            <p class="text-gray-600 mb-6">"<span id="cat-name"></span>" kategorisini silmek istediğinizden emin misiniz?</p>
            <div class="flex space-x-4">
                <button onclick="closeDeleteModal()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">İptal</button>
                <button onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Sil</button>
            </div>
        </div>
    </div>

    <script>
        let deleteCategoryId = null;
        function deleteCategory(id, name) {
            deleteCategoryId = id;
            document.getElementById('cat-name').textContent = name;
            document.getElementById('delete-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            deleteCategoryId = null;
        }
        function confirmDelete() {
            if (!deleteCategoryId) return;
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'category-delete.php';
            const idInput = document.createElement('input');
            idInput.type = 'hidden'; idInput.name = 'id'; idInput.value = deleteCategoryId;
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden'; csrfInput.name = 'csrf_token'; csrfInput.value = '<?php echo generateCSRFToken(); ?>';
            form.appendChild(idInput); form.appendChild(csrfInput);
            document.body.appendChild(form); form.submit();
        }
        document.addEventListener('keydown', function(e){ if (e.key==='Escape'){ closeDeleteModal(); }});
    </script>
</body>
</html>




