<?php
/**
 * DevsJ - Chat Model
 * Handles all chat-related database operations
 */

require_once 'Database.php';

class ChatModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Send a new message
     */
    public function sendMessage($userId, $username, $message) {
        $sql = "INSERT INTO chat_messages (user_id, username, message, created_at) 
                VALUES (:user_id, :username, :message, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            ':user_id' => $userId,
            ':username' => $username,
            ':message' => trim($message)
        ]);
        
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    /**
     * Get all messages (for initial load)
     */
    public function getAllMessages($limit = 100) {
        $sql = "SELECT cm.*, u.username 
                FROM chat_messages cm
                LEFT JOIN users u ON cm.user_id = u.id
                ORDER BY cm.created_at DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $messages = $stmt->fetchAll();
        return array_reverse($messages); // Reverse to show oldest first
    }
    
    /**
     * Get messages after a specific ID (for polling new messages)
     */
    public function getNewMessages($lastMessageId) {
        $sql = "SELECT cm.*, u.username 
                FROM chat_messages cm
                LEFT JOIN users u ON cm.user_id = u.id
                WHERE cm.id > :last_message_id
                ORDER BY cm.created_at ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':last_message_id' => $lastMessageId]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get the last message ID
     */
    public function getLastMessageId() {
        $sql = "SELECT MAX(id) as last_id FROM chat_messages";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['last_id'] ? (int)$result['last_id'] : 0;
    }
    
    /**
     * Get message count
     */
    public function getMessageCount() {
        $sql = "SELECT COUNT(*) as count FROM chat_messages";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        return (int)$result['count'];
    }
    
    /**
     * Get message by ID
     */
    public function getMessageById($messageId) {
        $sql = "SELECT cm.*, u.username 
                FROM chat_messages cm
                LEFT JOIN users u ON cm.user_id = u.id
                WHERE cm.id = :id LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $messageId]);
        
        return $stmt->fetch();
    }
    
    /**
     * Update or insert user as online
     */
    public function updateUserActivity($userId, $username) {
        try {
            // Use VALUES() function to reference the inserted value in ON DUPLICATE KEY UPDATE
            $sql = "INSERT INTO online_users (user_id, username, last_activity) 
                    VALUES (:user_id, :username, NOW())
                    ON DUPLICATE KEY UPDATE 
                    last_activity = NOW(), 
                    username = VALUES(username)";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                ':user_id' => $userId,
                ':username' => $username
            ]);
            
            if (!$result) {
                error_log("Failed to execute updateUserActivity for user_id: {$userId}, username: {$username}");
                error_log("PDO Error Info: " . print_r($stmt->errorInfo(), true));
            }
            
            return $result;
        } catch (PDOException $e) {
            // Log the error for debugging
            error_log("PDOException in updateUserActivity: " . $e->getMessage());
            error_log("User ID: {$userId}, Username: {$username}");
            // Table doesn't exist - return false but don't throw
            return false;
        } catch (Exception $e) {
            error_log("Exception in updateUserActivity: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all online users (active in last 5 minutes)
     */
    public function getOnlineUsers($timeoutMinutes = 5) {
        $sql = "SELECT ou.user_id, ou.username, ou.last_activity,
                       u.id, u.username as actual_username
                FROM online_users ou
                LEFT JOIN users u ON ou.user_id = u.id
                WHERE ou.last_activity >= DATE_SUB(NOW(), INTERVAL :timeout MINUTE)
                ORDER BY ou.last_activity DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':timeout', $timeoutMinutes, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get all registered users with online status
     */
    public function getAllUsersWithStatus($timeoutMinutes = 10) {
        try {
            // Simplified query - users are online if they have activity within timeout
            // Using DATE_SUB for better MySQL optimization
            $sql = "SELECT u.id, u.username, u.email, u.created_at,
                           CASE 
                               WHEN ou.user_id IS NOT NULL 
                                AND ou.last_activity IS NOT NULL
                                AND ou.last_activity >= DATE_SUB(NOW(), INTERVAL :timeout MINUTE)
                               THEN 1 
                               ELSE 0 
                           END as is_online,
                           ou.last_activity
                    FROM users u
                    LEFT JOIN online_users ou ON u.id = ou.user_id
                    ORDER BY is_online DESC, ou.last_activity DESC, u.username ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':timeout', $timeoutMinutes, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            // If online_users table doesn't exist, return users without online status
            $sql = "SELECT id, username, email, created_at, 0 as is_online, NULL as last_activity
                    FROM users
                    ORDER BY username ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll();
        }
    }
    
    /**
     * Remove inactive users (cleanup)
     */
    public function cleanupInactiveUsers($timeoutMinutes = 10) {
        $sql = "DELETE FROM online_users 
                WHERE last_activity < DATE_SUB(NOW(), INTERVAL :timeout MINUTE)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':timeout', $timeoutMinutes, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    /**
     * Remove user from online list (on logout)
     */
    public function removeUserFromOnline($userId) {
        $sql = "DELETE FROM online_users WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user_id' => $userId]);
    }
}
?>

