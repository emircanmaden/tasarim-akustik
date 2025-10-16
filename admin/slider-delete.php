<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Security.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('slider.php'); }

$csrf_token = $_POST['csrf_token'] ?? '';
if (!Security::verifyCSRFToken($csrf_token)) { setFlashMessage('error', 'Güvenlik doğrulaması başarısız.'); redirect('slider.php'); }

$id = (int)($_POST['id'] ?? 0);
if (!$id) { setFlashMessage('error', 'Geçersiz istek.'); redirect('slider.php'); }

try {
    $db = Database::getInstance();
    $db->query('DELETE FROM slider WHERE id = ?', [$id]);
    setFlashMessage('success', 'Kayıt silindi.');
} catch (Exception $e) {
    error_log('slider-delete error: ' . $e->getMessage());
    setFlashMessage('error', 'Silme sırasında hata oluştu.');
}

redirect('slider.php');
?>


