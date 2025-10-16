<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../classes/Security.php';

requireAdmin();

$db = Database::getInstance();
$user = $db->fetch('SELECT * FROM admin_users WHERE id = ?', [$_SESSION['admin_user_id']]);
if (!$user) { setFlashMessage('error', 'Kullanıcı bulunamadı.'); redirect('dashboard.php'); }

$success_message = getFlashMessage('success');
$error_message = getFlashMessage('error');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!Security::verifyCSRFToken($csrf_token)) { $errors[] = 'Güvenlik doğrulaması başarısız.'; }

    if (isset($_POST['update_profile'])) {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if ($full_name === '') { $errors[] = 'İsim zorunludur.'; }
        if (!Security::validateEmail($email)) { $errors[] = 'Geçerli email giriniz.'; }
        if (!$errors) {
            try {
                $db->query('UPDATE admin_users SET full_name = ?, email = ? WHERE id = ?', [$full_name, $email, $user['id']]);
                $_SESSION['admin_username'] = $full_name;
                setFlashMessage('success', 'Profil güncellendi.');
                redirect('profile.php');
            } catch (Exception $e) {
                error_log('profile update error: ' . $e->getMessage());
                $errors[] = 'Profil güncellenemedi.';
            }
        }
    }

    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        if (!password_verify($current_password, $user['password'])) { $errors[] = 'Mevcut şifre yanlış.'; }
        if ($new_password !== $confirm_password) { $errors[] = 'Yeni şifreler eşleşmiyor.'; }
        if (!Security::validatePassword($new_password)) { $errors[] = 'Şifre yeterince güçlü değil.'; }
        if (!$errors) {
            try {
                $hash = password_hash($new_password, PASSWORD_BCRYPT);
                $db->query('UPDATE admin_users SET password = ? WHERE id = ?', [$hash, $user['id']]);
                setFlashMessage('success', 'Şifre güncellendi.');
                redirect('profile.php');
            } catch (Exception $e) {
                error_log('password change error: ' . $e->getMessage());
                $errors[] = 'Şifre güncellenemedi.';
            }
        }
    }
}

$page_title = 'Profil - Admin Panel';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1e40af'}}}}</script>
</head>
<body class="bg-gray-100">
    <?php include 'includes/admin-header.php'; ?>
    <div class="flex">
        <?php include 'includes/admin-sidebar.php'; ?>
        <div class="flex-1 p-8 space-y-8">
            <div class="mb-2">
                <h1 class="text-3xl font-bold text-gray-800">Profil</h1>
                <p class="text-gray-600">Hesap bilgilerinizi güncelleyin</p>
            </div>

            <?php if ($success_message): ?><div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div><?php endif; ?>
            <?php if ($error_message): ?><div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div><?php endif; ?>
            <?php if (!empty($errors)): ?><div class="alert alert-error"><ul class="list-disc pl-5"><?php foreach($errors as $err): ?><li><?php echo htmlspecialchars($err); ?></li><?php endforeach; ?></ul></div><?php endif; ?>

            <div class="grid md:grid-cols-2 gap-8">
                <form method="POST" class="bg-white rounded-lg shadow-lg p-6 space-y-4">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="update_profile" value="1">
                    <h2 class="text-xl font-semibold text-gray-800">Bilgiler</h2>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ad Soyad</label>
                        <input type="text" name="full_name" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($user['full_name']); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kullanıcı Adı</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>
                    <div>
                        <button type="submit" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">Kaydet</button>
                    </div>
                </form>

                <form method="POST" class="bg-white rounded-lg shadow-lg p-6 space-y-4">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="change_password" value="1">
                    <h2 class="text-xl font-semibold text-gray-800">Şifre Değiştir</h2>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mevcut Şifre</label>
                        <input type="password" name="current_password" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Yeni Şifre</label>
                        <input type="password" name="new_password" class="w-full px-4 py-3 border border-gray-300 rounded-lg" placeholder="En az 8 karakter, büyük/küçük harf, rakam ve özel karakter">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Yeni Şifre (Tekrar)</label>
                        <input type="password" name="confirm_password" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <button type="submit" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">Güncelle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>


