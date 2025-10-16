<?php
session_start();
require_once '../includes/functions.php';
require_once '../classes/Security.php';

// Güvenlik logu
if (isset($_SESSION['admin_user_id'])) {
    Security::logSecurityEvent('admin_logout', ['user_id' => $_SESSION['admin_user_id']]);
}

// Session'ı temizle
session_destroy();

// Login sayfasına yönlendir
redirect('login.php');
?>
