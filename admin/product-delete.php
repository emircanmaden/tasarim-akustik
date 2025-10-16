<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Product.php';
require_once '../classes/Security.php';

// Admin giriş kontrolü
requireAdmin();

// Sadece POST isteklerini kabul et
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('products.php');
}

// CSRF token kontrolü
$csrf_token = $_POST['csrf_token'] ?? '';
if (!Security::verifyCSRFToken($csrf_token)) {
    setFlashMessage('error', 'Güvenlik tokenı geçersiz.');
    redirect('products.php');
}

// Ürün ID'sini al
$product_id = (int)($_POST['id'] ?? 0);

if (!$product_id) {
    setFlashMessage('error', 'Geçersiz ürün ID.');
    redirect('products.php');
}

try {
    $product = new Product();
    
    // Ürünü sil
    $result = $product->delete($product_id);
    
    if ($result) {
        // Güvenlik logu
        Security::logSecurityEvent('product_deleted', [
            'product_id' => $product_id,
            'admin_user_id' => $_SESSION['admin_user_id']
        ]);
        
        setFlashMessage('success', 'Ürün başarıyla silindi.');
    } else {
        setFlashMessage('error', 'Ürün silinirken bir hata oluştu.');
    }
    
} catch (Exception $e) {
    error_log("Product delete error: " . $e->getMessage());
    setFlashMessage('error', 'Ürün silinirken bir hata oluştu.');
}

redirect('products.php');
?>
