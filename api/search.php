<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Product.php';
require_once '../classes/Security.php';

// CORS headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Sadece GET isteklerini kabul et
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Sadece GET istekleri kabul edilir.']);
    exit;
}

try {
    // Rate limiting kontrolü
    if (!Security::checkRateLimit('search', 20, 60)) {
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Çok fazla arama yapıyorsunuz. Lütfen bekleyin.']);
        exit;
    }
    
    // Arama terimini al ve temizle
    $query = Security::sanitizeInput($_GET['q'] ?? '');
    $limit = min((int)($_GET['limit'] ?? 20), 50); // Maksimum 50 sonuç
    
    // Arama terimi kontrolü
    if (empty($query) || strlen($query) < 2) {
        echo json_encode(['success' => true, 'results' => []]);
        exit;
    }
    
    // Arama terimi uzunluk kontrolü
    if (strlen($query) > 100) {
        echo json_encode(['success' => false, 'message' => 'Arama terimi çok uzun.']);
        exit;
    }
    
    // SQL injection kontrolü
    if (!Security::validateSQLInput($query)) {
        Security::logSecurityEvent('sql_injection_attempt', ['query' => $query]);
        echo json_encode(['success' => false, 'message' => 'Geçersiz arama terimi.']);
        exit;
    }
    
    // Ürün arama
    $product = new Product();
    $results = $product->search($query, $limit);
    
    // Sonuçları formatla
    $formatted_results = [];
    foreach ($results as $result) {
        $formatted_results[] = [
            'id' => $result['id'],
            'name' => $result['name'],
            'slug' => $result['slug'],
            'description' => substr($result['description'], 0, 150) . '...',
            'short_description' => $result['short_description'],
            'price' => number_format($result['price'], 2),
            'image' => $result['image'],
            'category_name' => $result['category_name'],
            'url' => 'product-detail.php?id=' . $result['id']
        ];
    }
    
    // Arama logu
    Security::logSecurityEvent('search_performed', [
        'query' => $query,
        'results_count' => count($formatted_results),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ]);
    
    echo json_encode([
        'success' => true,
        'query' => $query,
        'results' => $formatted_results,
        'total' => count($formatted_results)
    ]);
    
} catch (Exception $e) {
    // Hata logu
    error_log("Search API error: " . $e->getMessage());
    Security::logSecurityEvent('search_error', ['error' => $e->getMessage()]);
    
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Arama sırasında bir hata oluştu.']);
}
?>
