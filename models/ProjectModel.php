<?php
/**
 * DevsJ - Project Model
 * Handles project-related database operations
 */

require_once 'Database.php';

class ProjectModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all projects (for portfolio display)
     */
    public function getAllProjects($featuredOnly = false) {
        if ($featuredOnly) {
            $sql = "SELECT * FROM projects WHERE is_featured = 1 ORDER BY created_at DESC";
        } else {
            // Try featured first, if none, get all
            $sql = "SELECT * FROM projects ORDER BY is_featured DESC, created_at DESC";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get project by ID
     */
    public function getProjectById($id) {
        $sql = "SELECT * FROM projects WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Create a new project
     */
    public function createProject($title, $description, $technologies, $github_url, $demo_url, $image_url = null) {
        $sql = "INSERT INTO projects (title, description, technologies, github_url, demo_url, image_url, created_at) 
                VALUES (:title, :description, :technologies, :github_url, :demo_url, :image_url, NOW())";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':technologies' => $technologies,
            ':github_url' => $github_url,
            ':demo_url' => $demo_url,
            ':image_url' => $image_url
        ]);
    }
}
?>

