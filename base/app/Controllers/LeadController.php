<?php
class LeadController {
    private $auth;
    private $leadModel;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->leadModel = new Lead();
    }
    
    public function index() {
        $this->auth->requireAuth();
        
        $filters = [
            'search' => $_GET['search'] ?? '',
            'status' => $_GET['status'] ?? '',
            'source' => $_GET['source'] ?? ''
        ];
        
        $leads = $this->leadModel->getLeads($filters);
        $sources = $this->leadModel->getLeadSources();
        $agents = $this->leadModel->getAgents();
        
        require_once APP_ROOT . '/app/Views/leads/index.php';
    }
    
    public function add() {
        $this->auth->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->leadModel->addLead($_POST)) {
                $_SESSION['success'] = "Lead added successfully!";
                header("Location: " . APP_URL . "/leads");
                exit;
            } else {
                $error = "Failed to add lead!";
            }
        }
        
        require_once APP_ROOT . '/app/Views/leads/add.php';
    }
    
    public function edit($id) {
        $this->auth->requireAuth();
        
        $lead = $this->leadModel->getLeadById($id);
        
        if (!$lead) {
            header("Location: " . APP_URL . "/leads");
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->leadModel->updateLead($id, $_POST)) {
                $_SESSION['success'] = "Lead updated successfully!";
                header("Location: " . APP_URL . "/leads");
                exit;
            } else {
                $error = "Failed to update lead!";
            }
        }
        
        require_once APP_ROOT . '/app/Views/leads/edit.php';
    }
    
    public function delete($id) {
        $this->auth->requireRole([ROLE_ADMIN]);
        
        if ($this->leadModel->deleteLead($id)) {
            $_SESSION['success'] = "Lead deleted successfully!";
        } else {
            $_SESSION['error'] = "Failed to delete lead!";
        }
        
        header("Location: " . APP_URL . "/leads");
        exit;
    }
    
    public function publicForm() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->leadModel->addPublicLead($_POST)) {
                $success = "Thank you! We'll contact you soon.";
            } else {
                $error = "Failed to submit form. Please try again.";
            }
        }
        
        require_once APP_ROOT . '/app/Views/leads/public_form.php';
    }
}
?>