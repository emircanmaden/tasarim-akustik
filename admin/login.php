<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Security.php';

// Zaten giriş yapmışsa dashboard'a yönlendir
if (isAdmin()) {
    redirect('dashboard.php');
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = Security::sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error_message = 'Kullanıcı adı ve şifre gereklidir.';
    } else {
        try {
            $db = Database::getInstance();
            $user = $db->fetch("SELECT * FROM admin_users WHERE username = ? AND status = 1", [$username]);
            
            if ($user && password_verify($password, $user['password'])) {
                // Giriş başarılı
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_role'] = $user['role'];
                
                // Son giriş zamanını güncelle
                $db->query("UPDATE admin_users SET last_login = NOW() WHERE id = ?", [$user['id']]);
                
                // Güvenlik logu
                Security::logSecurityEvent('admin_login_success', ['user_id' => $user['id'], 'username' => $username]);
                
                redirect('dashboard.php');
            } else {
                $error_message = 'Kullanıcı adı veya şifre hatalı.';
                Security::logSecurityEvent('admin_login_failed', ['username' => $username, 'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown']);
            }
        } catch (Exception $e) {
            $error_message = 'Giriş sırasında bir hata oluştu.';
            error_log("Admin login error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Girişi - AkustikPanel</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#64748b',
                        accent: '#f59e0b'
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="bg-primary text-white w-16 h-16 rounded-lg flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-volume-up text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">AkustikPanel</h1>
            <p class="text-gray-600">Admin Paneli</p>
        </div>
        
        <!-- Login Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Giriş Yap</h2>
            
            <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Kullanıcı Adı
                    </label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="Kullanıcı adınızı giriniz"
                           value="<?php echo htmlspecialchars($username ?? ''); ?>">
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Şifre
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="Şifrenizi giriniz">
                </div>
                
                <button type="submit" 
                        class="w-full bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                    <i class="fas fa-sign-in-alt mr-2"></i>Giriş Yap
                </button>
            </form>
            
            <!-- Demo Credentials -->
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <h3 class="text-sm font-semibold text-blue-800 mb-2">Demo Giriş Bilgileri:</h3>
                <p class="text-sm text-blue-700">
                    <strong>Kullanıcı Adı:</strong> admin<br>
                    <strong>Şifre:</strong> admin123
                </p>
            </div>
        </div>
        
        <!-- Back to Site -->
        <div class="text-center mt-6">
            <a href="../index.php" class="text-primary hover:text-blue-700 transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i>Ana Siteye Dön
            </a>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            
            if (!username || !password) {
                e.preventDefault();
                alert('Lütfen tüm alanları doldurunuz.');
                return;
            }
            
            if (username.length < 3) {
                e.preventDefault();
                alert('Kullanıcı adı en az 3 karakter olmalıdır.');
                return;
            }
        });
        
        // Auto-focus on username field
        document.getElementById('username').focus();
    </script>
</body>
</html>
