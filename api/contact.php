<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Contact.php';
require_once '../classes/Security.php';

// CORS headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Sadece POST isteklerini kabul et
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Sadece POST istekleri kabul edilir.']);
    exit;
}

try {
    // Rate limiting kontrolü
    if (!Security::checkRateLimit('contact_form', 3, 300)) {
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Çok fazla istek gönderdiniz. Lütfen 5 dakika bekleyin.']);
        exit;
    }
    
    // CSRF token kontrolü
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrf_token)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Güvenlik tokenı geçersiz.']);
        exit;
    }
    
    // Input verilerini al ve temizle
    $name = Security::sanitizeInput($_POST['name'] ?? '');
    $email = Security::sanitizeInput($_POST['email'] ?? '');
    $phone = Security::sanitizeInput($_POST['phone'] ?? '');
    $subject = Security::sanitizeInput($_POST['subject'] ?? '');
    $message = Security::sanitizeInput($_POST['message'] ?? '');
    
    // Zorunlu alanları kontrol et
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Ad, email ve mesaj alanları zorunludur.']);
        exit;
    }
    
    // Email doğrulama
    if (!Security::validateEmail($email)) {
        echo json_encode(['success' => false, 'message' => 'Geçerli bir email adresi giriniz.']);
        exit;
    }
    
    // Telefon doğrulama (opsiyonel)
    if (!empty($phone) && !Security::validatePhone($phone)) {
        echo json_encode(['success' => false, 'message' => 'Geçerli bir telefon numarası giriniz.']);
        exit;
    }
    
    // Mesaj uzunluğu kontrolü
    if (strlen($message) < 10) {
        echo json_encode(['success' => false, 'message' => 'Mesaj en az 10 karakter olmalıdır.']);
        exit;
    }
    
    if (strlen($message) > 2000) {
        echo json_encode(['success' => false, 'message' => 'Mesaj en fazla 2000 karakter olabilir.']);
        exit;
    }
    
    // Spam kontrolü
    $contact = new Contact();
    $message_data = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $message
    ];
    
    if ($contact->isSpam($message_data)) {
        Security::logSecurityEvent('spam_attempt', $message_data);
        echo json_encode(['success' => false, 'message' => 'Mesajınız spam olarak algılandı.']);
        exit;
    }
    
    // Mesajı kaydet
    $message_id = $contact->saveMessage($message_data);
    
    if ($message_id) {
        // Otomatik yanıt gönder
        $contact->sendAutoReply($email, $name);
        
        // Admin bildirimi gönder
        $contact->sendAdminNotification($message_data);
        
        // Başarı logu
        Security::logSecurityEvent('contact_message_saved', ['message_id' => $message_id]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağız.',
            'message_id' => $message_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Mesaj gönderilirken bir hata oluştu.']);
    }
    
} catch (Exception $e) {
    // Hata logu
    error_log("Contact form error: " . $e->getMessage());
    Security::logSecurityEvent('contact_form_error', ['error' => $e->getMessage()]);
    
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Sunucu hatası oluştu. Lütfen daha sonra tekrar deneyin.']);
}
?>
