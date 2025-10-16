<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
enforceMaintenanceIfNeeded();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Çerez Politikası - <?php echo htmlspecialchars(getSetting('site_title', 'AkustikPanel')); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1e40af'}}}}</script>
    <meta name="robots" content="noindex">
</head>
<body class="bg-gray-50">
    <?php include 'includes/header.php'; ?>
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-gray-800">Çerez Politikası</h1>
        </div>
    </div>
    <main class="container mx-auto px-4 py-10">
        <div class="bg-white rounded-lg shadow p-6 prose max-w-none">
            <p>Bu site, kullanıcı deneyimini iyileştirmek için çerezler kullanır.</p>
            <h2>Çerez Nedir?</h2>
            <p>Çerezler, web sitesinin cihazınızda sakladığı küçük metin dosyalarıdır.</p>
            <h2>Kullanılan Çerez Türleri</h2>
            <ul>
                <li>Oturum çerezleri (gerekli)</li>
                <li>Analitik çerezler (isteğe bağlı)</li>
            </ul>
            <h2>Çerezleri Yönetme</h2>
            <p>Tarayıcı ayarlarından çerez tercihlerinizi değiştirebilirsiniz.</p>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>



