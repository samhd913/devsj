<?php
require_once 'config.php';
require_once VIEWMODELS_PATH . '/AuthViewModel.php';
require_once MODELS_PATH . '/ChatModel.php';

$pageTitle = "چت روم";
$authViewModel = new AuthViewModel();
$authViewModel->requireLogin();

$chatModel = new ChatModel();

// CRITICAL: Mark user as online when entering chatroom page
// This ensures user is marked online on server side before page loads
try {
    $result = $chatModel->updateUserActivity($_SESSION['user_id'], $_SESSION['username']);
    if (!$result) {
        // If update failed, might be table issue - log but continue
        error_log("Failed to update user activity for user_id: " . $_SESSION['user_id']);
    }
} catch (Exception $e) {
    // Silent fail if table doesn't exist - JavaScript will handle it
    error_log("Exception updating user activity: " . $e->getMessage());
}

include 'views/header.php';
?>

<section class="chatroom-section py-5">
    <div class="container">
        <div class="chatroom-header mb-4">
            <h1 class="chatroom-title neon-text-glow">
                <i class="fas fa-comments me-2"></i>
                چت روم
            </h1>
            <p class="chatroom-welcome">
                Welcome, 
                <span class="neon-accent"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </p>
        </div>
        
        <div class="row">
            <!-- Users Sidebar -->
            <div class="col-md-3 col-lg-3 mb-4 mb-md-0 order-md-1 order-2">
                <div class="users-sidebar neon-card">
                    <div class="users-header">
                        <h5 class="users-title mb-0">
                            <i class="fas fa-users me-2"></i>
                            کاربران
                        </h5>
                        <small class="text-light" id="usersCount" style="opacity: 0.7;">در حال بارگذاری...</small>
                    </div>
                    <div class="users-list" id="usersList">
                        <div class="users-loading text-center py-4">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">در حال بارگذاری...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Chat Container -->
            <div class="col-md-9 col-lg-9 order-md-2 order-1">
                <div class="chat-container neon-card">
                    <!-- Chat Messages Area -->
                    <div class="chat-messages" id="chatMessages">
                        <div class="chat-loading text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">در حال بارگذاری...</span>
                            </div>
                            <p class="mt-3 text-light" style="opacity: 0.7;">در حال بارگذاری پیام‌ها...</p>
                        </div>
                    </div>
                    
                    <!-- Chat Input Area -->
                    <div class="chat-input-area">
                        <div class="chat-status-bar mb-2">
                            <small class="text-light" style="opacity: 0.8;">
                                <i class="fas fa-circle text-success me-1"></i>
                                <span id="onlineUsers">در حال اتصال...</span>
                            </small>
                            <small class="text-light float-end" style="opacity: 0.8;">
                                <i class="fas fa-user me-1"></i>
                                <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </small>
                        </div>
                        <form id="chatForm" class="d-flex gap-2">
                            <input 
                                type="text" 
                                id="messageInput" 
                                class="form-control neon-input chat-input" 
                                placeholder="پیام خود را بنویسید..."
                                autocomplete="off"
                                maxlength="500"
                            >
                            <button type="submit" class="btn btn-neon-primary chat-send-btn" id="sendBtn">
                                <i class="fas fa-paper-plane me-2"></i>
                                ارسال
                            </button>
                        </form>
                        <div class="chat-input-hint mt-2">
                            <small class="text-light" style="opacity: 0.7;">
                                <i class="fas fa-info-circle me-1"></i>
                                پیام‌های شما برای همه کاربران نمایش داده می‌شود
                            </small>
                        </div>
                        <div class="text-center mt-3">
                            <a href="dashboard.php" class="btn btn-neon-outline btn-sm">
                                <i class="fas fa-arrow-right me-2"></i>بازگشت به داشبورد
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Store current user info and WebSocket config
const currentUserId = <?php echo $_SESSION['user_id']; ?>;
const currentUsername = '<?php echo addslashes($_SESSION['username']); ?>';
const SITE_URL = '<?php echo SITE_URL; ?>';
const WS_PORT = 8080;
</script>

<script src="<?php echo SITE_URL; ?>/assets/js/chat.js"></script>

<?php include 'views/footer.php'; ?>

