<?php
// SEO Helper Functions

class SEO {
    
    // Meta tags oluşturma
    public static function generateMetaTags($title, $description, $keywords = '', $image = '', $url = '') {
        $site_name = 'AkustikPanel';
        $site_url = 'https://akustikpanel.com';
        
        // Default values
        if (empty($url)) {
            $url = $site_url . $_SERVER['REQUEST_URI'];
        }
        
        if (empty($image)) {
            $image = $site_url . '/assets/images/og-default.jpg';
        }
        
        $meta_tags = [
            // Basic Meta Tags
            'title' => $title . ' - ' . $site_name,
            'description' => $description,
            'keywords' => $keywords,
            
            // Open Graph Tags
            'og:title' => $title,
            'og:description' => $description,
            'og:image' => $image,
            'og:url' => $url,
            'og:type' => 'website',
            'og:site_name' => $site_name,
            'og:locale' => 'tr_TR',
            
            // Twitter Card Tags
            'twitter:card' => 'summary_large_image',
            'twitter:title' => $title,
            'twitter:description' => $description,
            'twitter:image' => $image,
            
            // Additional Meta Tags
            'robots' => 'index, follow',
            'author' => $site_name,
            'viewport' => 'width=device-width, initial-scale=1.0',
            'theme-color' => '#1e40af',
            'msapplication-TileColor' => '#1e40af',
        ];
        
        return $meta_tags;
    }
    
    // JSON-LD structured data oluşturma
    public static function generateStructuredData($type, $data) {
        $structured_data = [];
        
        switch ($type) {
            case 'organization':
                $structured_data = [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => 'AkustikPanel',
                    'url' => 'https://akustikpanel.com',
                    'logo' => 'https://akustikpanel.com/assets/images/logo.png',
                    'description' => 'Profesyonel akustik panel çözümleri ile ses yalıtımı. Yüksek kaliteli akustik paneller, ses emici malzemeler ve uzman danışmanlık hizmeti.',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Merkez Mahallesi, Akustik Sokak No:123',
                        'addressLocality' => 'İstanbul',
                        'postalCode' => '34000',
                        'addressCountry' => 'TR'
                    ],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+90-212-555-0123',
                        'contactType' => 'customer service',
                        'email' => 'info@akustikpanel.com'
                    ],
                    'sameAs' => [
                        'https://www.facebook.com/akustikpanel',
                        'https://www.instagram.com/akustikpanel',
                        'https://www.linkedin.com/company/akustikpanel'
                    ]
                ];
                break;
                
            case 'product':
                $structured_data = [
                    '@context' => 'https://schema.org',
                    '@type' => 'Product',
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'image' => $data['image'],
                    'url' => $data['url'],
                    'brand' => [
                        '@type' => 'Brand',
                        'name' => 'AkustikPanel'
                    ],
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => $data['price'],
                        'priceCurrency' => 'TRY',
                        'availability' => $data['stock_quantity'] > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                        'seller' => [
                            '@type' => 'Organization',
                            'name' => 'AkustikPanel'
                        ]
                    ],
                    'category' => $data['category_name']
                ];
                break;
                
            case 'breadcrumb':
                $structured_data = [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => []
                ];
                
                $position = 1;
                foreach ($data as $item) {
                    $structured_data['itemListElement'][] = [
                        '@type' => 'ListItem',
                        'position' => $position,
                        'name' => $item['name'],
                        'item' => $item['url']
                    ];
                    $position++;
                }
                break;
                
            case 'faq':
                $structured_data = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => []
                ];
                
                foreach ($data as $faq) {
                    $structured_data['mainEntity'][] = [
                        '@type' => 'Question',
                        'name' => $faq['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $faq['answer']
                        ]
                    ];
                }
                break;
        }
        
        return $structured_data;
    }
    
    // Canonical URL oluşturma
    public static function generateCanonicalUrl($url = '') {
        if (empty($url)) {
            $url = 'https://akustikpanel.com' . $_SERVER['REQUEST_URI'];
        }
        
        // Remove query parameters for canonical URL
        $url = strtok($url, '?');
        
        return $url;
    }
    
    // Meta tags'leri HTML olarak render etme
    public static function renderMetaTags($meta_tags) {
        $html = '';
        
        foreach ($meta_tags as $property => $content) {
            if (empty($content)) continue;
            
            $content = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
            
            if (in_array($property, ['title'])) {
                $html .= "<title>{$content}</title>\n";
            } elseif (strpos($property, 'og:') === 0 || strpos($property, 'twitter:') === 0) {
                $html .= "<meta property=\"{$property}\" content=\"{$content}\">\n";
            } else {
                $html .= "<meta name=\"{$property}\" content=\"{$content}\">\n";
            }
        }
        
        return $html;
    }
    
    // JSON-LD structured data'yı HTML olarak render etme
    public static function renderStructuredData($structured_data) {
        if (empty($structured_data)) return '';
        
        $json = json_encode($structured_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return "<script type=\"application/ld+json\">{$json}</script>\n";
    }
    
    // URL'yi SEO dostu hale getirme
    public static function createSEOFriendlyUrl($text) {
        // Türkçe karakterleri değiştir
        $turkish_chars = ['ç', 'ğ', 'ı', 'ö', 'ş', 'ü', 'Ç', 'Ğ', 'I', 'İ', 'Ö', 'Ş', 'Ü'];
        $english_chars = ['c', 'g', 'i', 'o', 's', 'u', 'c', 'g', 'i', 'i', 'o', 's', 'u'];
        $text = str_replace($turkish_chars, $english_chars, $text);
        
        // Küçük harfe çevir
        $text = strtolower($text);
        
        // Özel karakterleri temizle
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        
        // Boşlukları tire ile değiştir
        $text = preg_replace('/[\s-]+/', '-', $text);
        
        // Başındaki ve sonundaki tireleri temizle
        $text = trim($text, '-');
        
        return $text;
    }
    
    // Sayfa hızı optimizasyonu için preload linkleri
    public static function generatePreloadLinks($resources) {
        $html = '';
        
        foreach ($resources as $resource) {
            $as = $resource['as'] ?? 'script';
            $type = $resource['type'] ?? '';
            $crossorigin = isset($resource['crossorigin']) ? ' crossorigin' : '';
            
            $html .= "<link rel=\"preload\" href=\"{$resource['href']}\" as=\"{$as}\"";
            
            if ($type) {
                $html .= " type=\"{$type}\"";
            }
            
            $html .= "{$crossorigin}>\n";
        }
        
        return $html;
    }
    
    // Critical CSS inline etme
    public static function getCriticalCSS() {
        return "
        /* Critical CSS for above-the-fold content */
        body{font-family:system-ui,-apple-system,sans-serif;margin:0;padding:0;background:#f9fafb}
        .container{max-width:1200px;margin:0 auto;padding:0 1rem}
        .bg-primary{background-color:#1e40af}
        .text-white{color:#fff}
        .py-16{padding-top:4rem;padding-bottom:4rem}
        .text-center{text-align:center}
        .text-4xl{font-size:2.25rem;line-height:2.5rem}
        .font-bold{font-weight:700}
        .mb-6{margin-bottom:1.5rem}
        .px-4{padding-left:1rem;padding-right:1rem}
        .max-w-4xl{max-width:56rem}
        .mx-auto{margin-left:auto;margin-right:auto}
        ";
    }
}
?>
