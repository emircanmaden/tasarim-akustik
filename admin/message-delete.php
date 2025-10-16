<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Contact.php';
require_once '../classes/Security.php';

// Admin giriş kontrolü
requireAdmin();

// Sadece POST isteklerini kabul et
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('messages.php');
}

// CSRF token kontrolü
$csrf_token = $_POST['csrf_token'] ?? '';
if (!Security::verifyCSRFToken($csrf_token)) {
    setFlashMessage('error', 'Güvenlik tokenı geçersiz.');
    redirect('messages.php');
}

// Mesaj ID'sini al
$message_id = (int)($_POST['id'] ?? 0);

if (!$message_id) {
    setFlashMessage('error', 'Geçersiz mesaj ID.');
    redirect('messages.php');
}

try {
    $contact = new Contact();
    
    // Mesajı sil
    $result = $contact->deleteMessage($message_id);
    
    if ($result) {
        // Güvenlik logu
        Security::logSecurityEvent('message_deleted', [
            'message_id' => $message_id,
            'admin_user_id' => $_SESSION['admin_user_id']
        ]);
        
        setFlashMessage('success', 'Mesaj başarıyla silindi.');
    } else {
        setFlashMessage('error', 'Mesaj silinirken bir hata oluştu.');
    }
    
} catch (Exception $e) {
    error_log("Message delete error: " . $e->getMessage());
    setFlashMessage('error', 'Mesaj silinirken bir hata oluştu.');
}

redirect('messages.php');
?>
