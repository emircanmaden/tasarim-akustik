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
    <title>Gizlilik Politikası - <?php echo htmlspecialchars(getSetting('site_title', 'AkustikPanel')); ?></title>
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
            <h1 class="text-3xl font-bold text-gray-800">Gizlilik Politikası</h1>
        </div>
    </div>
    <main class="container mx-auto px-4 py-10">
        <div class="bg-white rounded-lg shadow p-6 prose max-w-none">
            <p>Bu gizlilik politikası, <?php echo htmlspecialchars(getSetting('site_title', 'AkustikPanel')); ?> tarafından sağlanan hizmetler kapsamında kişisel verilerin işlenme esaslarını açıklar.</p>
            <h2>Toplanan Veriler</h2>
            <ul>
                <li>İletişim formu aracılığıyla paylaşılan ad, email, telefon ve mesaj içeriği</li>
                <li>IP adresi, tarayıcı bilgileri gibi teknik veriler</li>
            </ul>
            <h2>Verilerin Kullanım Amaçları</h2>
            <ul>
                <li>Talep ve sorularınıza yanıt vermek</li>
                <li>Hizmet kalitesini artırmak ve güvenliği sağlamak</li>
            </ul>
            <h2>Çerezler</h2>
            <p>Site deneyimini geliştirmek için çerezler kullanılabilir. Çerez tercihlerinizi tarayıcı ayarlarından yönetebilirsiniz.</p>
            <h2>Veri Paylaşımı</h2>
            <p>Kişisel verileriniz, kanuni zorunluluklar dışında üçüncü kişilerle paylaşılmaz.</p>
            <h2>İletişim</h2>
            <p>Gizlilik ile ilgili sorularınız için <a href="mailto:<?php echo htmlspecialchars(getSetting('contact_email','info@akustikpanel.com')); ?>"><?php echo htmlspecialchars(getSetting('contact_email','info@akustikpanel.com')); ?></a> adresinden bize ulaşabilirsiniz.</p>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
</body>
</html>



