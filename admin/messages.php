<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Contact.php';

// Admin giriş kontrolü
requireAdmin();

// Sayfalama parametreleri
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$status = !empty($_GET['status']) ? $_GET['status'] : null;

// Contact sınıfını başlat
$contact = new Contact();

// Verileri çek
$messages = $contact->getAllMessages($page, $limit, $status);
$total_messages = $contact->getTotalMessages($status);
$message_stats = $contact->getStats();

// Sayfalama hesaplama
$pagination = calculatePagination($page, $total_messages, $limit);

// Flash mesajları
$success_message = getFlashMessage('success');
$error_message = getFlashMessage('error');

$page_title = "Mesaj Yönetimi - Admin Panel";
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#64748b',
                        accent: '#f59e0b'
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-gray-100">
    <!-- Admin Header -->
    <?php include 'includes/admin-header.php'; ?>
    
    <div class="flex">
        <!-- Sidebar -->
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Page Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Mesaj Yönetimi</h1>
                    <p class="text-gray-600">İletişim mesajlarını görüntüleyin ve yönetin</p>
                </div>
            </div>
            
            <!-- Flash Messages -->
            <?php if ($success_message): ?>
            <div class="alert alert-success mb-6">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
            <div class="alert alert-error mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
            <?php endif; ?>
            
            <!-- Stats Cards -->
            <div class="grid md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Toplam Mesaj</p>
                            <p class="text-3xl font-bold text-gray-800"><?php echo $message_stats['total_messages']; ?></p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-envelope text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Yeni Mesaj</p>
                            <p class="text-3xl font-bold text-red-600"><?php echo $message_stats['new_messages']; ?></p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-full">
                            <i class="fas fa-bell text-red-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Okunmuş</p>
                            <p class="text-3xl font-bold text-yellow-600"><?php echo $message_stats['read_messages']; ?></p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <i class="fas fa-eye text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Yanıtlanmış</p>
                            <p class="text-3xl font-bold text-green-600"><?php echo $message_stats['replied_messages']; ?></p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-reply text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <div class="flex flex-col lg:flex-row gap-4">
                    <!-- Status Filter -->
                    <div class="lg:w-64">
                        <select onchange="filterByStatus(this.value)" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Tüm Durumlar</option>
                            <option value="new" <?php echo $status === 'new' ? 'selected' : ''; ?>>Yeni</option>
                            <option value="read" <?php echo $status === 'read' ? 'selected' : ''; ?>>Okunmuş</option>
                            <option value="replied" <?php echo $status === 'replied' ? 'selected' : ''; ?>>Yanıtlanmış</option>
                        </select>
                    </div>
                    
                    <!-- Clear Button -->
                    <a href="messages.php" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition duration-300 text-center">
                        <i class="fas fa-times mr-2"></i>Temizle
                    </a>
                </div>
            </div>
            
            <!-- Messages Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">
                        Mesajlar (<?php echo $total_messages; ?>)
                    </h2>
                </div>
                
                <?php if (empty($messages)): ?>
                <div class="p-8 text-center">
                    <i class="fas fa-envelope text-4xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-600 mb-2">Mesaj Bulunamadı</h3>
                    <p class="text-gray-500">
                        <?php if ($status): ?>
                            Bu durumda mesaj bulunamadı.
                        <?php else: ?>
                            Henüz hiç mesaj alınmamış.
                        <?php endif; ?>
                    </p>
                </div>
                <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gönderen</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Konu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mesaj</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarih</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach($messages as $message): ?>
                            <tr class="hover:bg-gray-50 <?php echo $message['status'] === 'new' ? 'bg-blue-50' : ''; ?>">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($message['name']); ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($message['email']); ?>
                                        </div>
                                        <?php if ($message['phone']): ?>
                                        <div class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($message['phone']); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($message['subject'] ?: 'Konu belirtilmemiş'); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 max-w-xs">
                                        <?php echo htmlspecialchars(substr($message['message'], 0, 100)); ?>
                                        <?php if (strlen($message['message']) > 100): ?>...<?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        <?php echo $message['status'] === 'new' ? 'bg-red-100 text-red-800' : 
                                                  ($message['status'] === 'read' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'); ?>">
                                        <?php echo $message['status'] === 'new' ? 'Yeni' : 
                                                  ($message['status'] === 'read' ? 'Okundu' : 'Yanıtlandı'); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('d.m.Y H:i', strtotime($message['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="viewMessage(<?php echo $message['id']; ?>)" 
                                                class="text-blue-600 hover:text-blue-900 transition duration-300"
                                                title="Görüntüle">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if ($message['status'] === 'new'): ?>
                                        <button onclick="markAsRead(<?php echo $message['id']; ?>)" 
                                                class="text-yellow-600 hover:text-yellow-900 transition duration-300"
                                                title="Okundu Olarak İşaretle">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <?php endif; ?>
                                        <button onclick="deleteMessage(<?php echo $message['id']; ?>, '<?php echo htmlspecialchars($message['name']); ?>')" 
                                                class="text-red-600 hover:text-red-900 transition duration-300"
                                                title="Sil">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Toplam <?php echo $pagination['total_items']; ?> mesajdan 
                            <?php echo (($pagination['current_page'] - 1) * $pagination['items_per_page']) + 1; ?>-<?php echo min($pagination['current_page'] * $pagination['items_per_page'], $pagination['total_items']); ?> arası gösteriliyor
                        </div>
                        
                        <div class="flex space-x-2">
                            <?php if ($pagination['has_prev']): ?>
                            <a href="?page=<?php echo $pagination['prev_page']; ?><?php echo $status ? '&status=' . $status : ''; ?>" 
                               class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-300">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $page - 2); $i <= min($pagination['total_pages'], $page + 2); $i++): ?>
                            <a href="?page=<?php echo $i; ?><?php echo $status ? '&status=' . $status : ''; ?>" 
                               class="px-3 py-2 border border-gray-300 rounded-lg transition duration-300 <?php echo $i == $page ? 'bg-primary text-white border-primary' : 'hover:bg-gray-50'; ?>">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>
                            
                            <?php if ($pagination['has_next']): ?>
                            <a href="?page=<?php echo $pagination['next_page']; ?><?php echo $status ? '&status=' . $status : ''; ?>" 
                               class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-300">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Message View Modal -->
    <div id="message-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-6 max-w-2xl w-full max-h-full overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Mesaj Detayı</h3>
                <button onclick="closeMessageModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="message-content"></div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Mesajı Sil</h3>
            <p class="text-gray-600 mb-6">
                "<span id="message-name"></span>" adlı kişinin mesajını silmek istediğinizden emin misiniz? 
                Bu işlem geri alınamaz.
            </p>
            <div class="flex space-x-4">
                <button onclick="closeDeleteModal()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-300">
                    İptal
                </button>
                <button onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-300">
                    Sil
                </button>
            </div>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="../assets/js/main.js"></script>
    <script>
        let deleteMessageId = null;
        
        function filterByStatus(status) {
            const url = new URL(window.location);
            if (status) {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }
        
        function viewMessage(id) {
            fetch(`message-view.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('message-content').innerHTML = data.html;
                        document.getElementById('message-modal').classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    } else {
                        alert('Mesaj yüklenirken bir hata oluştu.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Mesaj yüklenirken bir hata oluştu.');
                });
        }
        
        function closeMessageModal() {
            document.getElementById('message-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        function markAsRead(id) {
            fetch('message-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${id}&status=read&csrf_token=<?php echo generateCSRFToken(); ?>`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Durum güncellenirken bir hata oluştu.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Durum güncellenirken bir hata oluştu.');
            });
        }
        
        function deleteMessage(id, name) {
            deleteMessageId = id;
            document.getElementById('message-name').textContent = name;
            document.getElementById('delete-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            deleteMessageId = null;
        }
        
        function confirmDelete() {
            if (deleteMessageId) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'message-delete.php';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = 'csrf_token';
                csrfInput.value = '<?php echo generateCSRFToken(); ?>';
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = deleteMessageId;
                
                form.appendChild(csrfInput);
                form.appendChild(idInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // ESC tuşu ile modalları kapatma
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMessageModal();
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
