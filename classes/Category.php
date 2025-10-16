<?php
require_once __DIR__ . '/../config/database.php';

class Category {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Tüm kategorileri getir
    public function getAll($status = null) {
        $where = "";
        $params = [];
        
        if ($status !== null) {
            $where = "WHERE status = ?";
            $params[] = $status;
        }
        
        $sql = "SELECT * FROM categories {$where} ORDER BY sort_order ASC, name ASC";
        return $this->db->fetchAll($sql, $params);
    }
    
    // Aktif kategorileri getir
    public function getActive() {
        return $this->getAll(1);
    }
    
    // Tek kategori getir
    public function getById($id) {
        $sql = "SELECT * FROM categories WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    // Slug ile kategori getir
    public function getBySlug($slug) {
        $sql = "SELECT * FROM categories WHERE slug = ? AND status = 1";
        return $this->db->fetch($sql, [$slug]);
    }
    
    // Kategori oluştur
    public function create($data) {
        try {
            $this->db->beginTransaction();
            
            $sql = "INSERT INTO categories (name, slug, description, image, status, sort_order) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $params = [
                $data['name'],
                $data['slug'],
                $data['description'],
                $data['image'],
                $data['status'] ?? 1,
                $data['sort_order'] ?? 0
            ];
            
            $this->db->query($sql, $params);
            $category_id = $this->db->lastInsertId();
            
            $this->db->commit();
            return $category_id;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Kategori güncelle
    public function update($id, $data) {
        try {
            $this->db->beginTransaction();
            
            $sql = "UPDATE categories SET 
                    name = ?, slug = ?, description = ?, image = ?, 
                    status = ?, sort_order = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = ?";
            
            $params = [
                $data['name'],
                $data['slug'],
                $data['description'],
                $data['image'],
                $data['status'] ?? 1,
                $data['sort_order'] ?? 0,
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
    
    // Kategori sil
    public function delete($id) {
        try {
            $this->db->beginTransaction();
            
            // Kategoriye ait ürün var mı kontrol et
            $product_count = $this->db->fetch("SELECT COUNT(*) as count FROM products WHERE category_id = ? AND status = 1", [$id]);
            
            if ($product_count['count'] > 0) {
                throw new Exception("Bu kategoriye ait ürünler bulunduğu için silinemez.");
            }
            
            // Soft delete - status'u 0 yap
            $this->db->query("UPDATE categories SET status = 0, updated_at = CURRENT_TIMESTAMP WHERE id = ?", [$id]);
            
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
            $sql = "SELECT id FROM categories WHERE slug = ?";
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
    
    // Kategoriye ait ürün sayısını getir
    public function getProductCount($category_id) {
        $sql = "SELECT COUNT(*) as count FROM products WHERE category_id = ? AND status = 1";
        $result = $this->db->fetch($sql, [$category_id]);
        return $result['count'];
    }
    
    // Kategori sıralamasını güncelle
    public function updateSortOrder($categories) {
        try {
            $this->db->beginTransaction();
            
            foreach ($categories as $index => $category_id) {
                $this->db->query("UPDATE categories SET sort_order = ? WHERE id = ?", [$index + 1, $category_id]);
            }
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Kategori istatistikleri
    public function getStats() {
        $stats = [];
        
        // Toplam kategori sayısı
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM categories WHERE status = 1");
        $stats['total_categories'] = $result['total'];
        
        // En çok ürüne sahip kategori
        $result = $this->db->fetch("SELECT c.name, COUNT(p.id) as product_count 
                                   FROM categories c 
                                   LEFT JOIN products p ON c.id = p.category_id AND p.status = 1 
                                   WHERE c.status = 1 
                                   GROUP BY c.id 
                                   ORDER BY product_count DESC 
                                   LIMIT 1");
        $stats['most_popular_category'] = $result;
        
        return $stats;
    }
    
    // Kategori ağacı oluştur (gelecekte alt kategoriler için)
    public function getTree($parent_id = null) {
        $sql = "SELECT * FROM categories WHERE status = 1 ORDER BY sort_order ASC, name ASC";
        $categories = $this->db->fetchAll($sql);
        
        return $this->buildTree($categories, $parent_id);
    }
    
    // Kategori ağacı oluşturma yardımcı fonksiyonu
    private function buildTree($categories, $parent_id = null) {
        $tree = [];
        
        foreach ($categories as $category) {
            if ($category['parent_id'] == $parent_id) {
                $children = $this->buildTree($categories, $category['id']);
                if ($children) {
                    $category['children'] = $children;
                }
                $tree[] = $category;
            }
        }
        
        return $tree;
    }
}
?>
