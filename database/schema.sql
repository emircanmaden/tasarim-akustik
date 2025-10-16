-- AkustikPanel Database Schema
-- Created for PHP 8+ with PDO support

CREATE DATABASE IF NOT EXISTS akustikpanel_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE akustikpanel_db;

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_sort_order (sort_order)
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    gallery JSON,
    specifications JSON,
    faqs JSON,
    featured TINYINT(1) DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    stock_quantity INT DEFAULT 0,
    meta_title VARCHAR(200),
    meta_description VARCHAR(500),
    meta_keywords VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_featured (featured),
    INDEX idx_price (price),
    FULLTEXT idx_search (name, description, short_description)
);

-- Slider table
CREATE TABLE slider (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    subtitle VARCHAR(300),
    description TEXT,
    image VARCHAR(255) NOT NULL,
    button_text VARCHAR(50),
    button_url VARCHAR(255),
    status TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_sort_order (sort_order)
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Admin users table
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    status TINYINT(1) DEFAULT 1,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_status (status)
);

-- Settings table
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('text', 'number', 'boolean', 'json') DEFAULT 'text',
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
);

-- Blog posts table (for future use)
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    content LONGTEXT,
    excerpt VARCHAR(500),
    featured_image VARCHAR(255),
    status ENUM('draft', 'published') DEFAULT 'draft',
    author_id INT,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES admin_users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_published_at (published_at),
    FULLTEXT idx_content (title, content, excerpt)
);

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (username, email, password, full_name, role) VALUES 
('admin', 'admin@akustikpanel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Site Yöneticisi', 'admin');

-- Insert default categories
INSERT INTO categories (name, slug, description, sort_order) VALUES 
('Akustik Paneller', 'akustik-paneller', 'Ses yalıtımı için özel olarak tasarlanmış akustik paneller', 1),
('Ses Emici Malzemeler', 'ses-emici-malzemeler', 'Çeşitli ses emici malzemeler ve yalıtım ürünleri', 2),
('Montaj Aksesuarları', 'montaj-aksesuarlari', 'Akustik panel montajı için gerekli aksesuarlar', 3);

-- Insert sample products
INSERT INTO products (name, slug, description, short_description, price, category_id, image, featured, specifications) VALUES 
('Premium Akustik Panel 60x60', 'premium-akustik-panel-60x60', 'Yüksek kaliteli ses yalıtımı sağlayan premium akustik panel. Modern tasarımı ile her mekana uyum sağlar.', 'Premium kalite akustik panel, 60x60 cm boyutlarında.', 89.99, 1, 'uploads/products/premium-panel-60x60.jpg', 1, '{"boyut": "60x60 cm", "kalınlık": "4 cm", "malzeme": "Melamin köpük", "renk": "Beyaz"}'),
('Klasik Akustik Panel 30x30', 'klasik-akustik-panel-30x30', 'Geleneksel tasarımı ile klasik akustik panel. Uygun fiyatlı ve etkili ses yalıtımı.', 'Klasik tasarım akustik panel, 30x30 cm boyutlarında.', 45.99, 1, 'uploads/products/klasik-panel-30x30.jpg', 1, '{"boyut": "30x30 cm", "kalınlık": "3 cm", "malzeme": "Poliüretan köpük", "renk": "Gri"}'),
('Ses Emici Köpük Panel', 'ses-emici-kopuk-panel', 'Özel ses emici köpük malzemeden üretilmiş panel. Yüksek ses emme kapasitesi.', 'Ses emici köpük malzeme ile üretilmiş panel.', 35.99, 2, 'uploads/products/ses-emici-kopuk.jpg', 1, '{"boyut": "50x50 cm", "kalınlık": "5 cm", "malzeme": "Akustik köpük", "renk": "Mavi"}');

-- Insert sample slider items
INSERT INTO slider (title, subtitle, description, image, button_text, button_url, sort_order) VALUES 
('Profesyonel Akustik Çözümler', 'Ses Yalıtımında Uzman', 'Modern ve estetik akustik paneller ile mekanlarınızın ses kalitesini artırın. Uzman ekibimizle profesyonel hizmet.', 'uploads/slider/slider-1.jpg', 'Ürünleri İncele', 'products.php', 1),
('Kaliteli Malzeme, Uygun Fiyat', 'En İyi Akustik Paneller', 'Yüksek kaliteli malzemelerle üretilen akustik panellerimiz uygun fiyatlarla hizmetinizde.', 'uploads/slider/slider-2.jpg', 'Fiyatları Gör', 'products.php', 2),
('Uzman Montaj Hizmeti', 'Profesyonel Kurulum', 'Deneyimli ekibimizle akustik panel montajı ve kurulum hizmeti sunuyoruz.', 'uploads/slider/slider-3.jpg', 'İletişime Geç', 'contact.php', 3);

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES 
('site_title', 'AkustikPanel - Ses Yalıtım Uzmanı', 'text', 'Site başlığı'),
('site_description', 'Profesyonel akustik panel çözümleri ile ses yalıtımı. Yüksek kaliteli akustik paneller, ses emici malzemeler ve uzman danışmanlık hizmeti.', 'text', 'Site açıklaması'),
('contact_email', 'info@akustikpanel.com', 'text', 'İletişim email adresi'),
('contact_phone', '+90 (212) 555 0123', 'text', 'İletişim telefon numarası'),
('contact_address', 'Merkez Mahallesi, Akustik Sokak No:123, 34000 İstanbul, Türkiye', 'text', 'İletişim adresi'),
('products_per_page', '12', 'number', 'Sayfa başına ürün sayısı'),
('featured_products_count', '6', 'number', 'Öne çıkan ürün sayısı'),
('enable_contact_form', '1', 'boolean', 'İletişim formu aktif mi'),
('maintenance_mode', '0', 'boolean', 'Bakım modu aktif mi');
