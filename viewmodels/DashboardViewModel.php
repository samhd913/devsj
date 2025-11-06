<?php
/**
 * DevsJ - Dashboard ViewModel
 * Handles dashboard data and logic
 */

require_once MODELS_PATH . '/UserModel.php';
require_once MODELS_PATH . '/ProjectModel.php';

class DashboardViewModel {
    private $userModel;
    private $projectModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
        $this->projectModel = new ProjectModel();
    }
    
    /**
     * Get dashboard data for current user
     */
    public function getDashboardData($userId) {
        $user = $this->userModel->findUserById($userId);
        $projects = $this->projectModel->getAllProjects();
        
        return [
            'user' => $user,
            'projects_count' => count($projects),
            'recent_projects' => array_slice($projects, 0, 3)
        ];
    }
}
?>

