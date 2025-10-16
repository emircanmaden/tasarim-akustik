<?php

class Security {
    
    // CSRF token oluşturma
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    // CSRF token doğrulama
    public static function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    // Input temizleme ve doğrulama
    public static function sanitizeInput($input) {
        if (is_array($input)) {
            return array_map([self::class, 'sanitizeInput'], $input);
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    // XSS koruması
    public static function preventXSS($data) {
        if (is_array($data)) {
            return array_map([self::class, 'preventXSS'], $data);
        }
        
        // HTML etiketlerini temizle
        $data = strip_tags($data);
        
        // Özel karakterleri encode et
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        
        return $data;
    }
    
    // SQL injection koruması (PDO prepared statements kullanıldığı için ekstra güvenlik)
    public static function validateSQLInput($input) {
        // Tehlikeli SQL karakterlerini kontrol et
        $dangerous_chars = [';', '--', '/*', '*/', 'xp_', 'sp_', 'exec', 'execute', 'union', 'select', 'insert', 'update', 'delete', 'drop', 'create', 'alter'];
        
        $input_lower = strtolower($input);
        foreach ($dangerous_chars as $char) {
            if (strpos($input_lower, $char) !== false) {
                return false;
            }
        }
        
        return true;
    }
    
    // Email doğrulama
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    // Telefon doğrulama
    public static function validatePhone($phone) {
        // Allow empty (optional field)
        if ($phone === null || trim($phone) === '') { return true; }
        // Keep leading +, strip other non-digits
        $normalized = '+' . preg_replace('/[^0-9]/', '', ltrim($phone, '+'));
        $digitsLen = strlen(preg_replace('/[^0-9]/', '', $normalized));
        return $digitsLen >= 7 && $digitsLen <= 15;
    }
    
    // Şifre güçlülük kontrolü
    public static function validatePassword($password) {
        // En az 8 karakter
        if (strlen($password) < 8) {
            return false;
        }
        
        // En az bir büyük harf
        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }
        
        // En az bir küçük harf
        if (!preg_match('/[a-z]/', $password)) {
            return false;
        }
        
        // En az bir rakam
        if (!preg_match('/[0-9]/', $password)) {
            return false;
        }
        
        // En az bir özel karakter
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            return false;
        }
        
        return true;
    }
    
    // Rate limiting
    public static function checkRateLimit($action, $limit = 5, $time_window = 300) {
        $key = $action . '_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        
        if (!isset($_SESSION['rate_limit'])) {
            $_SESSION['rate_limit'] = [];
        }
        
        $now = time();
        
        // Eski kayıtları temizle
        if (isset($_SESSION['rate_limit'][$key])) {
            $_SESSION['rate_limit'][$key] = array_filter(
                $_SESSION['rate_limit'][$key],
                function($timestamp) use ($now, $time_window) {
                    return ($now - $timestamp) < $time_window;
                }
            );
        } else {
            $_SESSION['rate_limit'][$key] = [];
        }
        
        // Limit kontrolü
        if (count($_SESSION['rate_limit'][$key]) >= $limit) {
            return false;
        }
        
        // Yeni isteği kaydet
        $_SESSION['rate_limit'][$key][] = $now;
        
        return true;
    }
    
    // IP adresi doğrulama
    public static function validateIP($ip) {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }
    
    // User Agent doğrulama
    public static function validateUserAgent($user_agent) {
        // Çok kısa veya çok uzun user agent'ları reddet
        if (strlen($user_agent) < 10 || strlen($user_agent) > 500) {
            return false;
        }
        
        // Tehlikeli karakterler
        $dangerous_chars = ['<', '>', '"', "'", '\\', '/', ';', '(', ')'];
        foreach ($dangerous_chars as $char) {
            if (strpos($user_agent, $char) !== false) {
                return false;
            }
        }
        
        return true;
    }
    
    // Dosya yükleme güvenliği
    public static function validateFileUpload($file, $allowed_types = ['image/jpeg', 'image/png', 'image/webp'], $max_size = 5242880) {
        // Dosya yüklendi mi?
        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }
        
        // Dosya boyutu kontrolü
        if ($file['size'] > $max_size) {
            return false;
        }
        
        // Dosya tipi kontrolü
        if (!in_array($file['type'], $allowed_types)) {
            return false;
        }
        
        // MIME type doğrulama
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mime_type, $allowed_types)) {
            return false;
        }
        
        // Dosya içeriği kontrolü (resim dosyaları için)
        if (in_array($file['type'], ['image/jpeg', 'image/png', 'image/webp'])) {
            $image_info = getimagesize($file['tmp_name']);
            if ($image_info === false) {
                return false;
            }
        }
        
        return true;
    }
    
    // Güvenli dosya adı oluşturma
    public static function generateSecureFilename($original_name) {
        $extension = pathinfo($original_name, PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time();
        
        // Güvenli karakterlerle sınırla
        $filename = preg_replace('/[^a-zA-Z0-9_-]/', '', $filename);
        
        return $filename . '.' . $extension;
    }
    
    // Session güvenliği
    public static function secureSession() {
        // Session ayarları
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Strict');
        
        // Session hijacking koruması
        if (!isset($_SESSION['user_agent'])) {
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
        } elseif ($_SESSION['user_agent'] !== ($_SERVER['HTTP_USER_AGENT'] ?? '')) {
            session_destroy();
            session_start();
        }
        
        // Session fixation koruması
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        } elseif (time() - $_SESSION['created'] > 1800) { // 30 dakika
            session_regenerate_id(true);
            $_SESSION['created'] = time();
        }
    }
    
    // Güvenli redirect
    public static function safeRedirect($url) {
        // URL doğrulama
        if (!filter_var($url, FILTER_VALIDATE_URL) && !preg_match('/^\/[^\/]/', $url)) {
            $url = '/';
        }
        
        // External URL'leri kontrol et
        if (strpos($url, 'http') === 0) {
            $parsed = parse_url($url);
            if ($parsed['host'] !== $_SERVER['HTTP_HOST']) {
                $url = '/';
            }
        }
        
        header("Location: " . $url);
        exit();
    }
    
    // Log kaydı
    public static function logSecurityEvent($event, $details = []) {
        $log_entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'event' => $event,
            'details' => $details
        ];
        
        $log_file = 'logs/security.log';
        if (!is_dir('logs')) {
            mkdir('logs', 0755, true);
        }
        
        file_put_contents($log_file, json_encode($log_entry) . "\n", FILE_APPEND | LOCK_EX);
    }
    
    // Captcha doğrulama (basit implementasyon)
    public static function verifyCaptcha($user_input, $session_key = 'captcha') {
        return isset($_SESSION[$session_key]) && 
               strtolower(trim($user_input)) === strtolower($_SESSION[$session_key]);
    }
    
    // Captcha oluşturma
    public static function generateCaptcha($session_key = 'captcha') {
        $captcha_text = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789'), 0, 5);
        $_SESSION[$session_key] = $captcha_text;
        return $captcha_text;
    }
}
?>
