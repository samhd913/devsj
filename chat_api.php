<?php
/**
 * DevsJ - Chat API
 * Handles AJAX requests for chat functionality
 */

// Set JSON header first
header('Content-Type: application/json; charset=utf-8');

// Error handler for JSON responses
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    // Only handle errors if output hasn't started
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'error' => 'خطای سیستم: ' . $errstr,
            'debug' => [
                'file' => basename($errfile),
                'line' => $errline
            ]
        ]);
        exit;
    }
});

// Exception handler
set_exception_handler(function($exception) {
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'error' => 'خطای سیستم: ' . $exception->getMessage(),
            'debug' => [
                'file' => basename($exception->getFile()),
                'line' => $exception->getLine()
            ]
        ]);
        exit;
    }
});

// Suppress HTML error output
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';
require_once VIEWMODELS_PATH . '/AuthViewModel.php';
require_once MODELS_PATH . '/ChatModel.php';

$authViewModel = new AuthViewModel();

// Check if user is logged in
if (!$authViewModel->isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'error' => 'لطفا ابتدا وارد حساب کاربری خود شوید'
    ]);
    exit;
}

try {
    $chatModel = new ChatModel();
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    
    // Update user activity on every API call (except for set_offline which is handled separately)
    // This ensures all users who are making API calls are marked as online
    if ($action !== 'set_offline') {
        try {
            $chatModel->updateUserActivity($_SESSION['user_id'], $_SESSION['username']);
        } catch (Exception $e) {
            // If table doesn't exist, continue without error (silent fail)
            // User will need to run migration
        }
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'خطا در اتصال: ' . $e->getMessage()
    ]);
    exit;
}

// Handle set_offline before updating activity (since user is leaving)
if ($action === 'set_offline') {
    handleSetOffline($chatModel, $_SESSION['user_id']);
    exit;
}

switch ($action) {
    case 'send':
        handleSendMessage($chatModel, $_SESSION['user_id'], $_SESSION['username']);
        break;
    
    case 'get_messages':
        handleGetMessages($chatModel);
        break;
    
    case 'get_new_messages':
        handleGetNewMessages($chatModel);
        break;
    
    case 'update_activity':
        handleUpdateActivity($chatModel, $_SESSION['user_id'], $_SESSION['username']);
        break;
    
    case 'get_users':
        handleGetUsers($chatModel);
        break;
    
    default:
        echo json_encode([
            'success' => false,
            'error' => 'عمل نامعتبر'
        ]);
        break;
}

/**
 * Handle send message request
 */
function handleSendMessage($chatModel, $userId, $username) {
    $message = trim($_POST['message'] ?? '');
    
    if (empty($message)) {
        echo json_encode([
            'success' => false,
            'error' => 'پیام نمی‌تواند خالی باشد'
        ]);
        return;
    }
    
    if (strlen($message) > 500) {
        echo json_encode([
            'success' => false,
            'error' => 'پیام نمی‌تواند بیشتر از 500 کاراکتر باشد'
        ]);
        return;
    }
    
    // Don't HTML encode here - it will be done in the frontend
    // Store raw message in database for flexibility
    
    $messageId = $chatModel->sendMessage($userId, $username, $message);
    
    if ($messageId) {
        // Get the full message data to return
        $sentMessage = $chatModel->getMessageById($messageId);
        
        echo json_encode([
            'success' => true,
            'message_id' => $messageId,
            'message' => 'پیام با موفقیت ارسال شد',
            'message_data' => $sentMessage
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'خطا در ارسال پیام'
        ]);
    }
}

/**
 * Handle get all messages request
 */
function handleGetMessages($chatModel) {
    $messages = $chatModel->getAllMessages(100);
    $lastMessageId = $chatModel->getLastMessageId();
    
    echo json_encode([
        'success' => true,
        'messages' => $messages,
        'last_message_id' => $lastMessageId
    ]);
}

/**
 * Handle get new messages request (polling)
 */
function handleGetNewMessages($chatModel) {
    $lastMessageId = isset($_GET['last_message_id']) ? (int)$_GET['last_message_id'] : 0;
    
    $newMessages = $chatModel->getNewMessages($lastMessageId);
    $currentLastId = $chatModel->getLastMessageId();
    
    echo json_encode([
        'success' => true,
        'messages' => $newMessages,
        'last_message_id' => $currentLastId,
        'has_new' => count($newMessages) > 0
    ]);
}

/**
 * Handle update user activity
 */
function handleUpdateActivity($chatModel, $userId, $username) {
    try {
        $result = $chatModel->updateUserActivity($userId, $username);
        
        // Cleanup inactive users periodically (10% chance to avoid too frequent cleanup)
        if (rand(1, 10) === 1) {
            try {
                // Cleanup users inactive for more than 15 minutes (more than our 10 min timeout)
                $chatModel->cleanupInactiveUsers(15);
            } catch (Exception $e) {
                // Silently fail cleanup
            }
        }
        
        echo json_encode([
            'success' => $result,
            'message' => 'Activity updated'
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => 'خطا در به‌روزرسانی فعالیت: ' . $e->getMessage()
        ]);
    }
}

/**
 * Handle get all users with status
 */
function handleGetUsers($chatModel) {
    try {
        // Store session user_id in local variable for closure
        $currentUserId = $_SESSION['user_id'];
        
        // CRITICAL: Update current user activity BEFORE fetching users list
        // This ensures current user is marked online before query runs
        $chatModel->updateUserActivity($currentUserId, $_SESSION['username']);
        
        // Use 10 minutes timeout - gives plenty of buffer for polling
        // Users poll every 2 seconds, so 10 minutes is very safe
        $users = $chatModel->getAllUsersWithStatus(10);
        
        // Format users for frontend - show real online status for ALL users
        $formattedUsers = array_map(function($user) {
            $userId = (int)$user['id'];
            $isOnline = (bool)$user['is_online'];
            
            // If user has recent activity (within timeout), they are online
            // Query already handles this correctly, so we trust the is_online value
            return [
                'id' => $userId,
                'username' => $user['username'],
                'is_online' => $isOnline,
                'last_activity' => $user['last_activity']
            ];
        }, $users);
        
        // Count online users
        $onlineCount = count(array_filter($formattedUsers, function($user) {
            return $user['is_online'];
        }));
        
        echo json_encode([
            'success' => true,
            'users' => $formattedUsers,
            'online_count' => $onlineCount,
            'total_count' => count($formattedUsers)
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => 'خطا در دریافت لیست کاربران: ' . $e->getMessage()
        ]);
    }
}

/**
 * Handle set user offline (when leaving chatroom)
 */
function handleSetOffline($chatModel, $userId) {
    try {
        $result = $chatModel->removeUserFromOnline($userId);
        
        // Return success (even if silently fails)
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'message' => 'User set offline'
        ]);
    } catch (Exception $e) {
        // Silently fail - don't show error when page is closing
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'message' => 'Offline status updated'
        ]);
    }
}
?>

