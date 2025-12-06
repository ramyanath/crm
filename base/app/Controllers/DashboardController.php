<?php
class DashboardController {
    private $auth;
    private $leadModel;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->leadModel = new Lead();
    }
    
    public function index() {
        $this->auth->requireAuth();
        
        $stats = $this->getDashboardStats();
        $activities = $this->leadModel->getActivities();
        
        require_once APP_ROOT . '/app/Views/dashboard/index.php';
    }
    
    private function getDashboardStats() {
        $user_id = $_SESSION['user_id'];
        $role = $_SESSION['user_role'];
        $db = Database::getInstance()->getConnection();
        
        $stats = [];
        
        // Total Leads
        if ($role === ROLE_AGENT) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM leads WHERE assigned_to = ?");
            $stmt->execute([$user_id]);
        } else {
            $stmt = $db->prepare("SELECT COUNT(*) FROM leads");
            $stmt->execute();
        }
        $stats['total_leads'] = $stmt->fetchColumn();
        
        // More stats logic...
        
        return $stats;
    }
}
?>