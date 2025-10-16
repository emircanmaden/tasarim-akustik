<?php
require_once __DIR__ . '/../config/database.php';

class Product {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Tüm ürünleri getir (sayfalama ile)
    public function getAll($page = 1, $limit = 12, $category_id = null, $search = null) {
        $offset = ($page - 1) * $limit;
        $where = "WHERE p.status = 1";
        $params = [];
        
        if ($category_id) {
            $where .= " AND p.category_id = ?";
            $params[] = $category_id;
        }
        
        if ($search) {
            $where .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.short_description LIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $params[] = $limit;
        $params[] = $offset;
        
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                {$where} 
                ORDER BY p.created_at DESC 
                LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    // Toplam ürün sayısını getir
    public function getTotal($category_id = null, $search = null) {
        $where = "WHERE status = 1";
        $params = [];
        
        if ($category_id) {
            $where .= " AND category_id = ?";
            $params[] = $category_id;
        }
        
        if ($search) {
            $where .= " AND (name LIKE ? OR description LIKE ? OR short_description LIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM products {$where}", $params);
        return $result['total'];
    }
    
    // Tek ürün getir
    public function getById($id) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ? AND p.status = 1";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    // Slug ile ürün getir
    public function getBySlug($slug) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.slug = ? AND p.status = 1";
        
        return $this->db->fetch($sql, [$slug]);
    }
    
    // Öne çıkan ürünleri getir
    public function getFeatured($limit = 6) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.featured = 1 AND p.status = 1 
                ORDER BY p.created_at DESC 
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    // Kategoriye göre ürünleri getir
    public function getByCategory($category_id, $limit = 12) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.category_id = ? AND p.status = 1 
                ORDER BY p.created_at DESC 
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$category_id, $limit]);
    }
    
    // Benzer ürünleri getir
    public function getRelated($product_id, $category_id, $limit = 4) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.category_id = ? AND p.id != ? AND p.status = 1 
                ORDER BY RAND() 
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$category_id, $product_id, $limit]);
    }
    
    // Ürün oluştur
    public function create($data) {
        try {
            $this->db->beginTransaction();
            
            $sql = "INSERT INTO products (name, slug, description, short_description, price, category_id, image, gallery, specifications, faqs, featured, status, stock_quantity, meta_title, meta_description, meta_keywords) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $params = [
                $data['name'],
                $data['slug'],
                $data['description'],
                $data['short_description'],
                $data['price'],
                $data['category_id'],
                $data['image'],
                json_encode($data['gallery'] ?? []),
                json_encode($data['specifications'] ?? []),
                json_encode($data['faqs'] ?? []),
                $data['featured'] ?? 0,
                $data['status'] ?? 1,
                $data['stock_quantity'] ?? 0,
                $data['meta_title'],
                $data['meta_description'],
                $data['meta_keywords']
            ];
            
            $this->db->query($sql, $params);
            $product_id = $this->db->lastInsertId();
            
            $this->db->commit();
            return $product_id;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Ürün güncelle
    public function update($id, $data) {
        try {
            $this->db->beginTransaction();
            
            $sql = "UPDATE products SET 
                    name = ?, slug = ?, description = ?, short_description = ?, 
                    price = ?, category_id = ?, image = ?, gallery = ?, specifications = ?, faqs = ?,
                    featured = ?, status = ?, stock_quantity = ?, meta_title = ?, 
                    meta_description = ?, meta_keywords = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = ?";
            
            $params = [
                $data['name'],
                $data['slug'],
                $data['description'],
                $data['short_description'],
                $data['price'],
                $data['category_id'],
                $data['image'],
                json_encode($data['gallery'] ?? []),
                json_encode($data['specifications'] ?? []),
                json_encode($data['faqs'] ?? []),
                $data['featured'] ?? 0,
                $data['status'] ?? 1,
                $data['stock_quantity'] ?? 0,
                $data['meta_title'],
                $data['meta_description'],
                $data['meta_keywords'],
                $id
            ];
            
            $this->db->query($sql, $params);
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Ürün sil
    public function delete($id) {
        try {
            $this->db->beginTransaction();
            
            // Soft delete - status'u 0 yap
            $this->db->query("UPDATE products SET status = 0, updated_at = CURRENT_TIMESTAMP WHERE id = ?", [$id]);
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Slug oluştur
    public function generateSlug($name, $exclude_id = null) {
        $slug = createSlug($name);
        $original_slug = $slug;
        $counter = 1;
        
        while (true) {
            $sql = "SELECT id FROM products WHERE slug = ?";
            $params = [$slug];
            
            if ($exclude_id) {
                $sql .= " AND id != ?";
                $params[] = $exclude_id;
            }
            
            $existing = $this->db->fetch($sql, $params);
            
            if (!$existing) {
                break;
            }
            
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    // Ürün arama
    public function search($query, $limit = 20) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 1 AND (
                    p.name LIKE ? OR 
                    p.description LIKE ? OR 
                    p.short_description LIKE ? OR
                    c.name LIKE ?
                ) 
                ORDER BY p.name ASC 
                LIMIT ?";
        
        $searchTerm = "%{$query}%";
        $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit];
        
        return $this->db->fetchAll($sql, $params);
    }
    
    // Stok güncelle
    public function updateStock($id, $quantity) {
        $sql = "UPDATE products SET stock_quantity = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $this->db->query($sql, [$quantity, $id]);
    }
    
    // Ürün istatistikleri
    public function getStats() {
        $stats = [];
        
        // Toplam ürün sayısı
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM products WHERE status = 1");
        $stats['total_products'] = $result['total'];
        
        // Öne çıkan ürün sayısı
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM products WHERE featured = 1 AND status = 1");
        $stats['featured_products'] = $result['total'];
        
        // Kategori sayısı
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM categories WHERE status = 1");
        $stats['total_categories'] = $result['total'];
        
        // Ortalama fiyat
        $result = $this->db->fetch("SELECT AVG(price) as avg_price FROM products WHERE status = 1");
        $stats['average_price'] = round($result['avg_price'], 2);
        
        return $stats;
    }
}
?>
