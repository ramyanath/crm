<?php
class Lead {
    private $db;
    private $auth;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->auth = new Auth();
    }
    
    public function getLeads($filters = []) {
        if (!$this->auth->isLoggedIn()) return [];
        
        $where = ["1=1"];
        $params = [];
        
        // Role-based filtering
        if ($this->auth->getUserRole() === ROLE_AGENT) {
            $where[] = "l.assigned_to = ?";
            $params[] = $_SESSION['user_id'];
        }
        
        // Apply filters
        if (!empty($filters['status'])) {
            $where[] = "l.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(l.name LIKE ? OR l.email LIKE ? OR l.phone LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['source'])) {
            $where[] = "l.source = ?";
            $params[] = $filters['source'];
        }
        
        $sql = "SELECT l.*, u.name as assigned_name 
                FROM leads l 
                LEFT JOIN users u ON l.assigned_to = u.id 
                WHERE " . implode(" AND ", $where) . " 
                ORDER BY l.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function addLead($data) {
        if (!$this->auth->isLoggedIn()) return false;
        
        // Validate assigned_to exists if provided
        $assigned_to = $data['assigned_to'] ?? $_SESSION['user_id'];
        if ($assigned_to) {
            $checkUser = $this->db->prepare("SELECT id FROM users WHERE id = ? AND status = 'active'");
            $checkUser->execute([$assigned_to]);
            if (!$checkUser->fetch()) {
                $assigned_to = $_SESSION['user_id'];
            }
        }
        
        $stmt = $this->db->prepare("
            INSERT INTO leads (name, email, phone, company, source, status, assigned_to, created_by) 
            VALUES (?, ?, ?, ?, ?, 'New', ?, ?)
        ");
        
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['company'] ?? '',
            $data['source'],
            $assigned_to,
            $_SESSION['user_id']
        ]);
    }
    
    // More methods...
}
?>