<footer class="bg-gray-800 text-white">
    <div class="container mx-auto px-4 py-12">
        <div class="grid md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div class="md:col-span-2">
                <div class="flex items-center space-x-3 mb-6">
                    <?php $logo = getSetting('site_logo'); ?>
                    <?php if (!empty($logo)): ?>
                    <img src="<?php echo htmlspecialchars($logo); ?>" alt="Logo" class="w-12 h-12 object-contain rounded-lg bg-white">
                    <?php else: ?>
                    <div class="bg-primary text-white w-12 h-12 rounded-lg flex items-center justify-center">
                        <i class="fas fa-volume-up text-xl"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h3 class="text-2xl font-bold"><?php echo htmlspecialchars(getSetting('site_title', 'AkustikPanel')); ?></h3>
                        <p class="text-gray-400"><?php echo htmlspecialchars(getSetting('site_tagline', 'Ses Yalıtım Uzmanı')); ?></p>
                    </div>
                </div>
                <p class="text-gray-300 mb-6 leading-relaxed">
                    Profesyonel akustik panel çözümleri ile mekanlarınızın ses kalitesini artırın. 
                    Yüksek kaliteli malzemeler, modern tasarım ve uzman montaj hizmeti ile 
                    ses yalıtımında güvenilir çözüm ortağınız.
                </p>
                <div class="flex space-x-4">
                    <?php $fb=getSetting('social_facebook','#'); $ig=getSetting('social_instagram','#'); $li=getSetting('social_linkedin','#'); $yt=getSetting('social_youtube','#'); ?>
                    <a href="<?php echo htmlspecialchars($fb ?: '#'); ?>" class="bg-primary hover:bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center transition duration-300" target="_blank" rel="noopener">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($ig ?: '#'); ?>" class="bg-primary hover:bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center transition duration-300" target="_blank" rel="noopener">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($li ?: '#'); ?>" class="bg-primary hover:bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center transition duration-300" target="_blank" rel="noopener">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($yt ?: '#'); ?>" class="bg-primary hover:bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center transition duration-300" target="_blank" rel="noopener">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-6">Hızlı Linkler</h4>
                <ul class="space-y-3">
                    <li><a href="index.php" class="text-gray-300 hover:text-white transition duration-300">Anasayfa</a></li>
                    <li><a href="products.php" class="text-gray-300 hover:text-white transition duration-300">Ürünler</a></li>
                    <li><a href="contact.php" class="text-gray-300 hover:text-white transition duration-300">İletişim</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Hakkımızda</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Blog</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-6">İletişim Bilgileri</h4>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-primary mt-1 mr-3"></i>
                        <div>
                            <p class="text-gray-300"><?php echo nl2br(htmlspecialchars(getSetting('contact_address', 'Şerifali Mahallesi, Alptekin Caddesi, No: 12/1, Ümraniye/İstanbul - TÜRKİYE'))); ?></p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone text-primary mr-3"></i>
                        <a href="tel:<?php echo preg_replace('/[^0-9\+]/','', getSetting('contact_phone', '+90 (212) 555 0123')); ?>" class="text-gray-300 hover:text-white transition duration-300">
                            <?php echo htmlspecialchars(getSetting('contact_phone', '+90 (212) 555 0123')); ?>
                        </a>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-primary mr-3"></i>
                        <a href="mailto:<?php echo htmlspecialchars(getSetting('contact_email', 'info@akustikpanel.com')); ?>" class="text-gray-300 hover:text-white transition duration-300">
                            <?php echo htmlspecialchars(getSetting('contact_email', 'info@akustikpanel.com')); ?>
                        </a>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-primary mr-3"></i>
                        <div>
                            <p class="text-gray-300">Pazartesi - Cuma: 09:00 - 18:00</p>
                            <p class="text-gray-300">Cumartesi: 09:00 - 15:00</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="border-t border-gray-700 mt-8 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-gray-400 text-sm mb-4 md:mb-0">
                    <p>&copy; <?php echo date('Y'); ?> AkustikPanel. Tüm hakları saklıdır.</p>
                </div>
                <div class="flex space-x-6 text-sm">
                    <a href="privacy.php" class="text-gray-400 hover:text-white transition duration-300">Gizlilik Politikası</a>
                    <a href="terms.php" class="text-gray-400 hover:text-white transition duration-300">Kullanım Şartları</a>
                    <a href="cookies.php" class="text-gray-400 hover:text-white transition duration-300">Çerez Politikası</a>
                </div>
            </div>
        </div>
    </div>
</footer>
