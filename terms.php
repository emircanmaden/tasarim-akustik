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
    <title>Kullanım Şartları - <?php echo htmlspecialchars(getSetting('site_title', 'AkustikPanel')); ?></title>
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
            <h1 class="text-3xl font-bold text-gray-800">Kullanım Şartları</h1>
        </div>
    </div>
    <main class="container mx-auto px-4 py-10">
        <div class="bg-white rounded-lg shadow p-6 prose max-w-none">
            <p>Bu web sitesini kullanarak aşağıdaki şartları kabul etmiş sayılırsınız.</p>
            <h2>Hizmetin Kapsamı</h2>
            <p>Site, ürün ve hizmetler hakkında bilgi sunar. İçerik haber verilmeksizin güncellenebilir.</p>
            <h2>Fikri Mülkiyet</h2>
            <p>Sitedeki tüm içerikler ilgili mevzuat kapsamında korunur. İzinsiz kopyalanamaz.</p>
            <h2>Sorumluluk Reddi</h2>
            <p>Site içeriğinin doğruluğu için çaba sarf edilir; ancak hatalardan dolayı sorumluluk kabul edilmez.</p>
            <h2>Değişiklik</h2>
            <p>Şartlar gerektiğinde güncellenebilir. Güncel versiyon site üzerinde yayımlanır.</p>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>



