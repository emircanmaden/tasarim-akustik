<?php
require_once __DIR__ . '/../config/database.php';

// Ensure UTF-8 output and internal encoding across the site
if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
}
ini_set('default_charset', 'UTF-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

// Settings helpers
function getSetting($key, $default = null) {
    $db = Database::getInstance();
    try {
        $row = $db->fetch("SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1", [$key]);
        if ($row && array_key_exists('setting_value', $row)) {
            return $row['setting_value'];
        }
    } catch (Exception $e) {
        // ignore and return default
    }
    return $default;
}

function setSetting($key, $value) {
    $db = Database::getInstance();
    $db->query(
        "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = CURRENT_TIMESTAMP",
        [$key, $value]
    );
}

function isMaintenanceMode() {
    return (int) getSetting('maintenance_mode', 0) === 1;
}

function isContactFormEnabled() {
    return (int) getSetting('enable_contact_form', 1) === 1;
}

function enforceMaintenanceIfNeeded() {
    if (!isMaintenanceMode()) { return; }
    if (php_sapi_name() === 'cli') { return; }
    // Allow admin area
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) { return; }
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($requestUri, '/admin/') !== false) { return; }
    // Allow maintenance page itself
    $self = basename($_SERVER['PHP_SELF'] ?? '');
    if ($self === 'maintenance.php') { return; }
    header('Location: maintenance.php', true, 302);
    exit;
}

// CSRF token oluşturma
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// CSRF token doğrulama
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Input temizleme ve doğrulama
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Email doğrulama
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Telefon doğrulama
function validatePhone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return strlen($phone) >= 10;
}

// Slider öğelerini getir
function getSliderItems() {
    $db = Database::getInstance();
    return $db->fetchAll("SELECT * FROM slider WHERE status = 1 ORDER BY sort_order ASC");
}

// Öne çıkan ürünleri getir
function getFeaturedProducts($limit = 6) {
    $db = Database::getInstance();
    return $db->fetchAll("SELECT * FROM products WHERE featured = 1 AND status = 1 ORDER BY created_at DESC LIMIT ?", [$limit]);
}

// Kategorileri getir
function getCategories() {
    $db = Database::getInstance();
    return $db->fetchAll("SELECT * FROM categories WHERE status = 1 ORDER BY name ASC");
}

// Ürünleri getir (sayfalama ile)
function getProducts($page = 1, $limit = 12, $category_id = null) {
    $db = Database::getInstance();
    $offset = ($page - 1) * $limit;
    
    $where = "WHERE status = 1";
    $params = [];
    
    if ($category_id) {
        $where .= " AND category_id = ?";
        $params[] = $category_id;
    }
    
    $params[] = $limit;
    $params[] = $offset;
    
    return $db->fetchAll("SELECT * FROM products $where ORDER BY created_at DESC LIMIT ? OFFSET ?", $params);
}

// Toplam ürün sayısını getir
function getTotalProducts($category_id = null) {
    $db = Database::getInstance();
    
    $where = "WHERE status = 1";
    $params = [];
    
    if ($category_id) {
        $where .= " AND category_id = ?";
        $params[] = $category_id;
    }
    
    $result = $db->fetch("SELECT COUNT(*) as total FROM products $where", $params);
    return $result['total'];
}

// Tek ürün detayını getir
function getProduct($id) {
    $db = Database::getInstance();
    return $db->fetch("SELECT p.*, c.name as category_name FROM products p 
                      LEFT JOIN categories c ON p.category_id = c.id 
                      WHERE p.id = ? AND p.status = 1", [$id]);
}

// İletişim mesajı kaydet
function saveContactMessage($name, $email, $phone, $subject, $message) {
    $db = Database::getInstance();
    
    try {
        $db->query("INSERT INTO contact_messages (name, email, phone, subject, message, created_at) 
                   VALUES (?, ?, ?, ?, ?, NOW())", 
                   [$name, $email, $phone, $subject, $message]);
        return true;
    } catch (Exception $e) {
        error_log("Contact message save failed: " . $e->getMessage());
        return false;
    }
}

// Sayfalama hesaplama
function calculatePagination($current_page, $total_items, $items_per_page) {
    $total_pages = ceil($total_items / $items_per_page);
    
    return [
        'current_page' => $current_page,
        'total_pages' => $total_pages,
        'total_items' => $total_items,
        'items_per_page' => $items_per_page,
        'has_prev' => $current_page > 1,
        'has_next' => $current_page < $total_pages,
        'prev_page' => $current_page > 1 ? $current_page - 1 : null,
        'next_page' => $current_page < $total_pages ? $current_page + 1 : null
    ];
}

// SEO dostu URL oluşturma
function createSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

// Resim yükleme ve optimizasyon
function uploadImage($file, $target_dir = 'uploads/') {
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowed_types)) {
        return false;
    }
    
    $max_size = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $max_size) {
        return false;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $target_path = $target_dir . $filename;
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        // Resim optimizasyonu (basit sıkıştırma)
        optimizeImage($target_path);
        return $filename;
    }
    
    return false;
}

// Resim optimizasyonu
function optimizeImage($image_path) {
    $info = getimagesize($image_path);
    if (!$info) return false;
    
    $mime = $info['mime'];
    
    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($image_path);
            imagejpeg($image, $image_path, 85); // %85 kalite
            break;
        case 'image/png':
            $image = imagecreatefrompng($image_path);
            imagepng($image, $image_path, 8); // 8 seviye sıkıştırma
            break;
    }
    
    if (isset($image)) {
        imagedestroy($image);
    }
    
    return true;
}

// Güvenli redirect
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Flash mesaj sistemi
function setFlashMessage($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

function getFlashMessage($type) {
    if (isset($_SESSION['flash'][$type])) {
        $message = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    return null;
}

// Admin giriş kontrolü
function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Admin sayfaları için giriş kontrolü
function requireAdmin() {
    if (!isAdmin()) {
        // Redirect to admin login within admin directory
        header('Location: login.php');
        exit();
    }
}
?>
