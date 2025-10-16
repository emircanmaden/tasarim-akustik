<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Contact.php';
require_once '../classes/Security.php';

// Admin giriş kontrolü
requireAdmin();

// Sadece GET isteklerini kabul et
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Sadece GET istekleri kabul edilir.']);
    exit;
}

// Mesaj ID'sini al
$message_id = (int)($_GET['id'] ?? 0);

if (!$message_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Geçersiz mesaj ID.']);
    exit;
}

try {
    $contact = new Contact();
    $message = $contact->getMessageById($message_id);
    
    if (!$message) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Mesaj bulunamadı.']);
        exit;
    }
    
    // Mesajı okundu olarak işaretle
    if ($message['status'] === 'new') {
        $contact->updateStatus($message_id, 'read');
    }
    
    // HTML içeriği oluştur
    $html = '
    <div class="space-y-6">
        <!-- Message Header -->
        <div class="border-b border-gray-200 pb-4">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-xl font-semibold text-gray-800">' . htmlspecialchars($message['name']) . '</h2>
                <span class="px-3 py-1 text-sm rounded-full ' . 
                    ($message['status'] === 'new' ? 'bg-red-100 text-red-800' : 
                     ($message['status'] === 'read' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800')) . '">
                    ' . ($message['status'] === 'new' ? 'Yeni' : 
                         ($message['status'] === 'read' ? 'Okundu' : 'Yanıtlandı')) . '
                </span>
            </div>
            <div class="text-sm text-gray-600">
                <p><strong>Email:</strong> ' . htmlspecialchars($message['email']) . '</p>
                ' . ($message['phone'] ? '<p><strong>Telefon:</strong> ' . htmlspecialchars($message['phone']) . '</p>' : '') . '
                <p><strong>Tarih:</strong> ' . date('d.m.Y H:i', strtotime($message['created_at'])) . '</p>
            </div>
        </div>
        
        <!-- Subject -->
        ' . ($message['subject'] ? '
        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Konu</h3>
            <p class="text-gray-700">' . htmlspecialchars($message['subject']) . '</p>
        </div>
        ' : '') . '
        
        <!-- Message Content -->
        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Mesaj</h3>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-gray-700 whitespace-pre-wrap">' . htmlspecialchars($message['message']) . '</p>
            </div>
        </div>
        
        <!-- Technical Info -->
        <div class="border-t border-gray-200 pt-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Teknik Bilgiler</h3>
            <div class="text-sm text-gray-600 space-y-1">
                <p><strong>IP Adresi:</strong> ' . htmlspecialchars($message['ip_address']) . '</p>
                <p><strong>User Agent:</strong> ' . htmlspecialchars(substr($message['user_agent'], 0, 100)) . '...</p>
                <p><strong>Mesaj ID:</strong> #' . $message['id'] . '</p>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex space-x-4 pt-4 border-t border-gray-200">
            <a href="mailto:' . htmlspecialchars($message['email']) . '?subject=Re: ' . urlencode($message['subject'] ?: 'Mesajınız') . '" 
               class="bg-primary hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition duration-300">
                <i class="fas fa-reply mr-2"></i>Yanıtla
            </a>
            ' . ($message['status'] !== 'replied' ? '
            <button onclick="markAsReplied(' . $message['id'] . ')" 
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition duration-300">
                <i class="fas fa-check mr-2"></i>Yanıtlandı Olarak İşaretle
            </button>
            ' : '') . '
            <button onclick="deleteMessage(' . $message['id'] . ', \'' . htmlspecialchars($message['name']) . '\')" 
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition duration-300">
                <i class="fas fa-trash mr-2"></i>Sil
            </button>
        </div>
    </div>';
    
    echo json_encode(['success' => true, 'html' => $html]);
    
} catch (Exception $e) {
    error_log("Message view error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Mesaj yüklenirken bir hata oluştu.']);
}
?>
