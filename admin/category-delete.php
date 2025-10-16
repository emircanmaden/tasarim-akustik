<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Category.php';
require_once '../classes/Security.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('categories.php'); }

$csrf_token = $_POST['csrf_token'] ?? '';
if (!Security::verifyCSRFToken($csrf_token)) {
    setFlashMessage('error', 'Güvenlik doğrulaması başarısız.');
    redirect('categories.php');
}

$id = (int)($_POST['id'] ?? 0);
if (!$id) { setFlashMessage('error', 'Geçersiz istek.'); redirect('categories.php'); }

try {
    $category = new Category();
    $category->delete($id);
    setFlashMessage('success', 'Kategori silindi.');
} catch (Exception $e) {
    error_log('category-delete error: ' . $e->getMessage());
    setFlashMessage('error', $e->getMessage());
}

redirect('categories.php');
?>


