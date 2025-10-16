<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Contact.php';
require_once '../classes/Security.php';

// Admin giriş kontrolü
requireAdmin();

// CORS headers
header('Content-Type: application/json');

// Sadece POST isteklerini kabul et
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Sadece POST istekleri kabul edilir.']);
    exit;
}

// CSRF token kontrolü
$csrf_token = $_POST['csrf_token'] ?? '';
if (!Security::verifyCSRFToken($csrf_token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Güvenlik tokenı geçersiz.']);
    exit;
}

// Mesaj ID'sini al
$message_id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!$message_id || !in_array($status, ['new', 'read', 'replied'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Geçersiz parametreler.']);
    exit;
}

try {
    $contact = new Contact();
    
    // Mesaj durumunu güncelle
    $result = $contact->updateStatus($message_id, $status);
    
    if ($result) {
        // Güvenlik logu
        Security::logSecurityEvent('message_status_updated', [
            'message_id' => $message_id,
            'new_status' => $status,
            'admin_user_id' => $_SESSION['admin_user_id']
        ]);
        
        echo json_encode(['success' => true, 'message' => 'Durum başarıyla güncellendi.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Durum güncellenirken bir hata oluştu.']);
    }
    
} catch (Exception $e) {
    error_log("Message status update error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Sunucu hatası oluştu.']);
}
?>
