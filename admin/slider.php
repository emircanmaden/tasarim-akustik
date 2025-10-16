<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Security.php';

requireAdmin();

$db = Database::getInstance();
$items = $db->fetchAll("SELECT * FROM slider ORDER BY sort_order ASC, id DESC");

$success_message = getFlashMessage('success');
$error_message = getFlashMessage('error');

$page_title = 'Slider Yönetimi - Admin Panel';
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
                <h1 class="text-3xl font-bold text-gray-800">Slider</h1>
                <a href="slider-add.php" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">Yeni Ekle</a>
            </div>

            <?php if ($success_message): ?><div class="alert alert-success mb-6"><?php echo htmlspecialchars($success_message); ?></div><?php endif; ?>
            <?php if ($error_message): ?><div class="alert alert-error mb-6"><?php echo htmlspecialchars($error_message); ?></div><?php endif; ?>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">Öğeler</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Başlık</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sıra</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($items)): ?>
                            <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">Kayıt yok.</td></tr>
                            <?php else: foreach ($items as $it): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex items-center space-x-3">
                                        <?php if ($it['image']): ?><img src="../<?php echo htmlspecialchars($it['image']); ?>" class="w-12 h-12 object-cover rounded"><?php endif; ?>
                                        <div>
                                            <div class="font-semibold"><?php echo htmlspecialchars($it['title']); ?></div>
                                            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($it['subtitle']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full <?php echo $it['status'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>"><?php echo $it['status'] ? 'Aktif' : 'Pasif'; ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo (int)$it['sort_order']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="slider-edit.php?id=<?php echo $it['id']; ?>" class="text-blue-600 hover:text-blue-900"><i class="fas fa-edit"></i></a>
                                        <button onclick="deleteItem(<?php echo $it['id']; ?>, '<?php echo htmlspecialchars($it['title']); ?>')" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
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
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Slider Öğesini Sil</h3>
            <p class="text-gray-600 mb-6">"<span id="item-title"></span>" öğesini silmek istiyor musunuz?</p>
            <div class="flex space-x-4">
                <button onclick="closeDeleteModal()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">İptal</button>
                <button onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Sil</button>
            </div>
        </div>
    </div>

    <script>
        let deleteId = null;
        function deleteItem(id, title){ deleteId = id; document.getElementById('item-title').textContent = title; document.getElementById('delete-modal').classList.remove('hidden'); document.body.style.overflow='hidden'; }
        function closeDeleteModal(){ document.getElementById('delete-modal').classList.add('hidden'); document.body.style.overflow='auto'; deleteId=null; }
        function confirmDelete(){ if(!deleteId) return; const f=document.createElement('form'); f.method='POST'; f.action='slider-delete.php'; const idI=document.createElement('input'); idI.type='hidden'; idI.name='id'; idI.value=deleteId; const c=document.createElement('input'); c.type='hidden'; c.name='csrf_token'; c.value='<?php echo generateCSRFToken(); ?>'; f.appendChild(idI); f.appendChild(c); document.body.appendChild(f); f.submit(); }
        document.addEventListener('keydown', e=>{ if(e.key==='Escape'){ closeDeleteModal(); } });
    </script>
</body>
</html>


