<?php
/**
 * DevsJ - WebSocket Server for Real-time Chat
 * Run this file to start the WebSocket server
 * 
 * Usage: php websocket_server.php
 */

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

require __DIR__ . '/vendor/autoload.php';
require_once 'config.php';
require_once MODELS_PATH . '/ChatModel.php';

class ChatWebSocket implements MessageComponentInterface {
    protected $clients;
    protected $users; // Map of connectionId => user info
    protected $pingCount; // Counter for periodic broadcasts
    
    public function __construct() {
        $this->clients = new \SplObjectStorage;
        $this->users = [];
        $this->pingCount = 0;
    }
    
    public function onOpen(ConnectionInterface $conn) {
        // Store the new connection
        $this->clients->attach($conn);
        
        echo "New connection! ({$conn->resourceId})\n";
    }
    
    public function onMessage(ConnectionInterface $from, $msg) {
        try {
            $data = json_decode($msg, true);
            
            if (!$data || !isset($data['action'])) {
                return;
            }
            
            switch ($data['action']) {
                case 'join':
                    $this->handleJoin($from, $data);
                    break;
                    
                case 'send_message':
                    $this->handleSendMessage($from, $data);
                    break;
                    
                case 'ping':
                    $this->handlePing($from);
                    break;
                    
                case 'leave':
                    $this->handleLeave($from);
                    break;
            }
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
    
    public function onClose(ConnectionInterface $conn) {
        // User disconnected - mark as offline
        $this->handleLeave($conn);
        
        // Remove connection
        $this->clients->detach($conn);
        
        echo "Connection {$conn->resourceId} has disconnected\n";
    }
    
    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }
    
    /**
     * Handle user joining chatroom
     */
    private function handleJoin(ConnectionInterface $conn, $data) {
        $userId = (int)($data['user_id'] ?? 0);
        $username = trim($data['username'] ?? '');
        
        if (!$userId || !$username) {
            echo "Invalid join data: user_id={$userId}, username={$username}\n";
            return;
        }
        
        // Store user info
        $this->users[$conn->resourceId] = [
            'user_id' => $userId,
            'username' => $username,
            'joined_at' => time()
        ];
        
        // Mark user as online in database IMMEDIATELY
        try {
            $chatModel = new ChatModel();
            $result = $chatModel->updateUserActivity($userId, $username);
            if (!$result) {
                echo "Warning: Failed to update activity for user {$userId} - but user is still tracked as connected\n";
                // Continue anyway - user is in $this->users so will be shown as online
            }
        } catch (Exception $e) {
            echo "Error updating activity: " . $e->getMessage() . "\n";
            // Continue anyway - user is in $this->users so will be shown as online
        }
        
        // IMPORTANT: Broadcast updated user list IMMEDIATELY after storing user info
        // This ensures all users see the new user as online right away
        // Even if database update failed, user is in $this->users so will be shown as online
        $this->broadcastUsersList();
        
        echo "User {$username} (ID: {$userId}) joined. Total connected: " . count($this->users) . "\n";
    }
    
    /**
     * Handle sending message
     */
    private function handleSendMessage(ConnectionInterface $from, $data) {
        $userInfo = $this->users[$from->resourceId] ?? null;
        
        if (!$userInfo) {
            return;
        }
        
        $message = trim($data['message'] ?? '');
        
        if (empty($message)) {
            return;
        }
        
        // Save message to database and update activity
        try {
            $chatModel = new ChatModel();
            
            // Update activity when sending message
            $chatModel->updateUserActivity($userInfo['user_id'], $userInfo['username']);
            
            $messageId = $chatModel->sendMessage(
                $userInfo['user_id'],
                $userInfo['username'],
                $message
            );
            
            if ($messageId) {
                $sentMessage = $chatModel->getMessageById($messageId);
                
                // Broadcast message to all connected clients
                $this->broadcastMessage($sentMessage);
            }
        } catch (Exception $e) {
            echo "Error sending message: " . $e->getMessage() . "\n";
        }
    }
    
    /**
     * Handle ping (keep-alive)
     */
    private function handlePing(ConnectionInterface $conn) {
        $userInfo = $this->users[$conn->resourceId] ?? null;
        
        if ($userInfo) {
            // Update activity in database (try, but don't fail if it doesn't work)
            try {
                $chatModel = new ChatModel();
                $chatModel->updateUserActivity($userInfo['user_id'], $userInfo['username']);
            } catch (Exception $e) {
                // Silent fail - user is still in $this->users so will be shown as online
            }
            
            // Broadcast updated users list more frequently (every 10th ping = every ~5 minutes)
            // This ensures users list stays updated even if database has issues
            $this->pingCount++;
            if ($this->pingCount >= 10) {
                $this->pingCount = 0;
                $this->broadcastUsersList();
            }
            
            // Send pong
            $conn->send(json_encode([
                'action' => 'pong',
                'timestamp' => time()
            ]));
        }
    }
    
    /**
     * Handle user leaving
     */
    private function handleLeave(ConnectionInterface $conn) {
        $userInfo = $this->users[$conn->resourceId] ?? null;
        
        if ($userInfo) {
            $userId = $userInfo['user_id'];
            $username = $userInfo['username'];
            
            // Remove user from online list in database IMMEDIATELY
            try {
                $chatModel = new ChatModel();
                $chatModel->removeUserFromOnline($userId);
            } catch (Exception $e) {
                echo "Error removing user from online: " . $e->getMessage() . "\n";
            }
            
            // Remove from users map
            unset($this->users[$conn->resourceId]);
            
            // Broadcast updated user list IMMEDIATELY
            // This ensures all users see the user as offline right away
            $this->broadcastUsersList();
            
            echo "User {$username} (ID: {$userId}) left. Total connected: " . count($this->users) . "\n";
        }
    }
    
    /**
     * Broadcast message to all clients
     */
    private function broadcastMessage($message) {
        $data = json_encode([
            'action' => 'new_message',
            'message' => $message
        ]);
        
        foreach ($this->clients as $client) {
            $client->send($data);
        }
    }
    
    /**
     * Broadcast updated users list to all clients
     */
    private function broadcastUsersList() {
        try {
            $chatModel = new ChatModel();
            
            // Get all registered users from database
            $allUsers = $chatModel->getAllUsersWithStatus(10);
            
            // Get list of currently connected user IDs
            $connectedUserIds = [];
            foreach ($this->users as $resourceId => $userInfo) {
                if (isset($userInfo['user_id'])) {
                    $connectedUserIds[] = (int)$userInfo['user_id'];
                }
            }
            
            // Format users - ensure connected users are ALWAYS online (priority)
            $formattedUsers = array_map(function($user) use ($connectedUserIds) {
                $userId = (int)$user['id'];
                
                // CRITICAL: If user is currently connected via WebSocket, they are DEFINITELY online
                // This takes priority over database status
                $isOnline = false;
                if (in_array($userId, $connectedUserIds)) {
                    // User is connected via WebSocket - they are online
                    $isOnline = true;
                } else {
                    // User is not connected - check database status
                    $isOnline = (bool)$user['is_online'];
                }
                
                return [
                    'id' => $userId,
                    'username' => $user['username'],
                    'is_online' => $isOnline,
                    'last_activity' => $user['last_activity']
                ];
            }, $allUsers);
            
            $onlineCount = count(array_filter($formattedUsers, function($u) {
                return $u['is_online'];
            }));
            
            $data = json_encode([
                'action' => 'users_update',
                'users' => $formattedUsers,
                'online_count' => $onlineCount,
                'total_count' => count($formattedUsers)
            ]);
            
            // Broadcast to all clients
            foreach ($this->clients as $client) {
                $client->send($data);
            }
        } catch (Exception $e) {
            echo "Error broadcasting users list: " . $e->getMessage() . "\n";
        }
    }
}

// Create WebSocket server
$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new ChatWebSocket()
        )
    ),
    8080 // WebSocket port
);

echo "WebSocket server started on port 8080\n";
echo "Press Ctrl+C to stop the server\n";

$server->run();

