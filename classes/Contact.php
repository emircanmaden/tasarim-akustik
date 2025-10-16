<?php
require_once __DIR__ . '/../config/database.php';

class Contact {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // İletişim mesajı kaydet
    public function saveMessage($data) {
        try {
            $this->db->beginTransaction();
            
            $sql = "INSERT INTO contact_messages (name, email, phone, subject, message, ip_address, user_agent, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $params = [
                $data['name'],
                $data['email'],
                $data['phone'],
                $data['subject'],
                $data['message'],
                $_SERVER['REMOTE_ADDR'] ?? '',
                $_SERVER['HTTP_USER_AGENT'] ?? ''
            ];
            
            $this->db->query($sql, $params);
            $message_id = $this->db->lastInsertId();
            
            $this->db->commit();
            return $message_id;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Tüm mesajları getir (admin için)
    public function getAllMessages($page = 1, $limit = 20, $status = null) {
        $offset = ($page - 1) * $limit;
        $where = "";
        $params = [];
        
        if ($status) {
            $where = "WHERE status = ?";
            $params[] = $status;
        }
        
        $params[] = $limit;
        $params[] = $offset;
        
        $sql = "SELECT * FROM contact_messages {$where} ORDER BY created_at DESC LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, $params);
    }
    
    // Toplam mesaj sayısını getir
    public function getTotalMessages($status = null) {
        $where = "";
        $params = [];
        
        if ($status) {
            $where = "WHERE status = ?";
            $params[] = $status;
        }
        
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM contact_messages {$where}", $params);
        return $result['total'];
    }
    
    // Tek mesaj getir
    public function getMessageById($id) {
        $sql = "SELECT * FROM contact_messages WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    // Mesaj durumunu güncelle
    public function updateStatus($id, $status) {
        $sql = "UPDATE contact_messages SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $this->db->query($sql, [$status, $id]);
    }
    
    // Mesaj sil
    public function deleteMessage($id) {
        $sql = "DELETE FROM contact_messages WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
    
    // Yeni mesaj sayısını getir
    public function getNewMessageCount() {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'");
        return $result['count'];
    }
    
    // Mesaj istatistikleri
    public function getStats() {
        $stats = [];
        
        // Toplam mesaj sayısı
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM contact_messages");
        $stats['total_messages'] = $result['total'];
        
        // Yeni mesaj sayısı
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM contact_messages WHERE status = 'new'");
        $stats['new_messages'] = $result['total'];
        
        // Okunmuş mesaj sayısı
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM contact_messages WHERE status = 'read'");
        $stats['read_messages'] = $result['total'];
        
        // Yanıtlanmış mesaj sayısı
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM contact_messages WHERE status = 'replied'");
        $stats['replied_messages'] = $result['total'];
        
        // Bu ay gelen mesaj sayısı
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM contact_messages WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
        $stats['this_month'] = $result['total'];
        
        return $stats;
    }
    
    // Spam kontrolü
    public function isSpam($data) {
        // Aynı IP'den son 1 saatte 5'ten fazla mesaj var mı?
        $sql = "SELECT COUNT(*) as count FROM contact_messages 
                WHERE ip_address = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
        $result = $this->db->fetch($sql, [$_SERVER['REMOTE_ADDR'] ?? '']);
        
        if ($result['count'] >= 5) {
            return true;
        }
        
        // Aynı email'den son 24 saatte 3'ten fazla mesaj var mı?
        $sql = "SELECT COUNT(*) as count FROM contact_messages 
                WHERE email = ? AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
        $result = $this->db->fetch($sql, [$data['email']]);
        
        if ($result['count'] >= 3) {
            return true;
        }
        
        // Spam kelimeler kontrolü
        $spam_words = ['viagra', 'casino', 'loan', 'free money', 'click here'];
        $message_text = strtolower($data['message'] . ' ' . $data['subject']);
        
        foreach ($spam_words as $word) {
            if (strpos($message_text, $word) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    // Email gönder (basit implementasyon)
    public function sendEmail($to, $subject, $message, $from = null) {
        if (!$from) {
            $from = 'noreply@akustikpanel.com';
        }
        
        $headers = [
            'From: ' . $from,
            'Reply-To: ' . $from,
            'X-Mailer: PHP/' . phpversion(),
            'Content-Type: text/html; charset=UTF-8'
        ];
        
        return mail($to, $subject, $message, implode("\r\n", $headers));
    }
    
    // Otomatik yanıt gönder
    public function sendAutoReply($email, $name) {
        $subject = "Mesajınız Alındı - AkustikPanel";
        $message = "
        <html>
        <head>
            <title>Mesajınız Alındı</title>
        </head>
        <body>
            <h2>Merhaba {$name},</h2>
            <p>Mesajınız başarıyla alındı. En kısa sürede size dönüş yapacağız.</p>
            <p>Teşekkürler,<br>AkustikPanel Ekibi</p>
        </body>
        </html>";
        
        return $this->sendEmail($email, $subject, $message);
    }
    
    // Admin bildirimi gönder
    public function sendAdminNotification($message_data) {
        $admin_email = 'admin@akustikpanel.com'; // Bu değer ayarlardan alınabilir
        $subject = "Yeni İletişim Mesajı - AkustikPanel";
        $message = "
        <html>
        <head>
            <title>Yeni İletişim Mesajı</title>
        </head>
        <body>
            <h2>Yeni İletişim Mesajı</h2>
            <p><strong>Ad:</strong> {$message_data['name']}</p>
            <p><strong>Email:</strong> {$message_data['email']}</p>
            <p><strong>Telefon:</strong> {$message_data['phone']}</p>
            <p><strong>Konu:</strong> {$message_data['subject']}</p>
            <p><strong>Mesaj:</strong></p>
            <p>{$message_data['message']}</p>
        </body>
        </html>";
        
        return $this->sendEmail($admin_email, $subject, $message);
    }
}
?>
