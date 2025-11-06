/**
 * DevsJ - Chat Room JavaScript
 * Real-time chat functionality with WebSocket
 */

class ChatRoom {
    constructor() {
        this.lastMessageId = 0;
        this.isPolling = false;
        this.pollInterval = null;
        this.messageContainer = document.getElementById('chatMessages');
        this.messageInput = document.getElementById('messageInput');
        this.chatForm = document.getElementById('chatForm');
        this.sendBtn = document.getElementById('sendBtn');
        this.onlineUsersEl = document.getElementById('onlineUsers');
        this.usersListEl = document.getElementById('usersList');
        this.usersCountEl = document.getElementById('usersCount');
        this.usersPollInterval = null;
        
        // WebSocket connection
        this.ws = null;
        this.useWebSocket = true; // Try WebSocket first
        
        this.init();
    }
    
    init() {
        // Try to connect via WebSocket first
        if (this.useWebSocket) {
            this.initWebSocket();
        } else {
            // Fallback to polling
            this.initPolling();
        }
        
        // Load initial messages
        this.loadMessages();
        
        // Setup form submission
        this.chatForm.addEventListener('submit', (e) => this.handleSubmit(e));
        
        // Auto-focus on input
        this.messageInput.focus();
        
        // Enable enter key to send (Shift+Enter for new line)
        this.messageInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.handleSubmit(e);
            }
        });
        
        // Update online status
        this.updateOnlineStatus();
        
        // Mark user as offline when leaving chatroom
        window.addEventListener('beforeunload', () => {
            this.disconnect();
        });
        
        window.addEventListener('unload', () => {
            this.disconnect();
        });
        
        window.addEventListener('pagehide', () => {
            this.disconnect();
        });
    }
    
    /**
     * Initialize WebSocket connection
     */
    initWebSocket() {
        // Connect directly to WebSocket server
        this.connectWebSocket();
    }
    
    /**
     * Connect to WebSocket server
     */
    connectWebSocket() {
        try {
            // Determine WebSocket URL
            const wsProtocol = window.location.protocol === 'https:' ? 'wss:' : 'ws:';
            const wsHost = window.location.hostname;
            const wsPort = '8080';
            const wsUrl = `${wsProtocol}//${wsHost}:${wsPort}`;
            
            this.ws = new WebSocket(wsUrl);
            
            this.ws.onopen = () => {
                console.log('WebSocket connected');
                this.isConnected = true;
                
                // Stop polling if active (WebSocket is more efficient)
                this.stopPolling();
                this.stopUsersPolling();
                
                // Join chatroom - server will broadcast users list immediately
                this.ws.send(JSON.stringify({
                    action: 'join',
                    user_id: currentUserId,
                    username: currentUsername
                }));
                
                // Start ping interval
                this.startWebSocketPing();
                
                // Also load users list via AJAX as fallback (in case WebSocket broadcast is delayed)
                setTimeout(() => {
                    this.loadUsers();
                }, 500);
            };
            
            this.ws.onmessage = (event) => {
                try {
                    const data = JSON.parse(event.data);
                    this.handleWebSocketMessage(data);
                } catch (error) {
                    console.error('Error parsing WebSocket message:', error);
                }
            };
            
            this.ws.onerror = (error) => {
                console.error('WebSocket error:', error);
                this.fallbackToPolling();
            };
            
            this.ws.onclose = () => {
                console.log('WebSocket disconnected');
                this.isConnected = false;
                this.stopWebSocketPing();
                
                // Fallback to polling if WebSocket fails
                if (this.useWebSocket) {
                    setTimeout(() => {
                        this.fallbackToPolling();
                    }, 2000);
                }
            };
            
        } catch (error) {
            console.error('Error creating WebSocket:', error);
            this.fallbackToPolling();
        }
    }
    
    /**
     * Handle WebSocket messages
     */
    handleWebSocketMessage(data) {
        switch (data.action) {
            case 'new_message':
                if (data.message) {
                    this.addMessageToChat(data.message);
                    this.lastMessageId = Math.max(this.lastMessageId, data.message.id);
                    if (this.isNearBottom()) {
                        this.scrollToBottom();
                    }
                }
                break;
                
            case 'users_update':
                if (data.users) {
                    this.displayUsers(data.users);
                    this.updateUsersCount(data.online_count || 0, data.total_count || 0);
                }
                break;
                
            case 'pong':
                // Keep-alive response
                break;
        }
    }
    
    /**
     * Start WebSocket ping interval
     */
    startWebSocketPing() {
        this.wsPingInterval = setInterval(() => {
            if (this.ws && this.ws.readyState === WebSocket.OPEN) {
                this.ws.send(JSON.stringify({
                    action: 'ping'
                }));
            }
        }, 30000); // Ping every 30 seconds
    }
    
    /**
     * Stop WebSocket ping interval
     */
    stopWebSocketPing() {
        if (this.wsPingInterval) {
            clearInterval(this.wsPingInterval);
            this.wsPingInterval = null;
        }
    }
    
    /**
     * Fallback to polling if WebSocket fails
     */
    fallbackToPolling() {
        console.log('Falling back to polling mode');
        this.useWebSocket = false;
        
        if (this.ws) {
            this.ws.close();
            this.ws = null;
        }
        
        this.stopWebSocketPing();
        
        // Initialize polling
        this.initPolling();
    }
    
    /**
     * Initialize polling mode (fallback)
     */
    initPolling() {
        // Mark user as online
        this.updateActivity().then(() => {
            this.loadUsers();
        });
        
        // Start polling for messages
        this.startPolling();
        
        // Start polling for users
        this.startUsersPolling();
        
        // Update activity when page becomes visible
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.updateActivity();
            }
        });
    }
    
    /**
     * Load all messages initially
     */
    async loadMessages() {
        try {
            const response = await fetch('chat_api.php?action=get_messages');
            
            // Check if response is JSON
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Non-JSON response:', text);
                this.showError('خطا در پاسخ سرور. لطفا صفحه را رفرش کنید.');
                return;
            }
            
            const data = await response.json();
            
            if (data.success) {
                this.lastMessageId = data.last_message_id || 0;
                this.displayMessages(data.messages);
                this.scrollToBottom();
            } else {
                this.showError(data.error || 'خطا در بارگذاری پیام‌ها');
            }
        } catch (error) {
            console.error('Error loading messages:', error);
            if (error instanceof SyntaxError) {
                this.showError('خطا در فرمت پاسخ سرور. لطفا جدول online_users را ایجاد کنید.');
            } else {
                this.showError('خطا در اتصال به سرور');
            }
        }
    }
    
    /**
     * Display messages in chat container
     */
    displayMessages(messages) {
        // Remove loading indicator
        const loadingEl = this.messageContainer.querySelector('.chat-loading');
        if (loadingEl) {
            loadingEl.remove();
        }
        
        messages.forEach(message => {
            this.addMessageToChat(message);
        });
    }
    
    /**
     * Add a single message to chat
     */
    addMessageToChat(message) {
        // Check if message already exists
        if (document.getElementById(`msg-${message.id}`)) {
            return;
        }
        
        const isCurrentUser = message.user_id == currentUserId;
        const messageEl = document.createElement('div');
        messageEl.id = `msg-${message.id}`;
        messageEl.className = `chat-message ${isCurrentUser ? 'own-message' : 'other-message'}`;
        
        const time = this.formatTime(message.created_at);
        
        messageEl.innerHTML = `
            <div class="message-header">
                <span class="message-username ${isCurrentUser ? 'neon-accent' : ''}">${this.escapeHtml(message.username)}</span>
                <span class="message-time">${time}</span>
            </div>
            <div class="message-content">${this.formatMessage(message.message)}</div>
        `;
        
        // Add animation
        messageEl.style.opacity = '0';
        messageEl.style.transform = 'translateY(10px)';
        
        this.messageContainer.appendChild(messageEl);
        
        // Animate in
        setTimeout(() => {
            messageEl.style.transition = 'all 0.3s ease';
            messageEl.style.opacity = '1';
            messageEl.style.transform = 'translateY(0)';
        }, 10);
        
        // Auto-scroll if user is near bottom
        if (this.isNearBottom()) {
            this.scrollToBottom();
        }
    }
    
    /**
     * Format message text (support basic formatting)
     */
    formatMessage(text) {
        // Escape HTML first
        text = this.escapeHtml(text);
        
        // URLs
        text = text.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" class="chat-link">$1</a>');
        
        // New lines
        text = text.replace(/\n/g, '<br>');
        
        return text;
    }
    
    /**
     * Format timestamp
     */
    formatTime(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = now - date;
        
        // If less than 1 minute ago
        if (diff < 60000) {
            return 'همین الان';
        }
        
        // If less than 1 hour ago
        if (diff < 3600000) {
            const minutes = Math.floor(diff / 60000);
            return `${minutes} دقیقه پیش`;
        }
        
        // If today
        if (date.toDateString() === now.toDateString()) {
            return date.toLocaleTimeString('fa-IR', { hour: '2-digit', minute: '2-digit' });
        }
        
        // Otherwise show date and time
        return date.toLocaleString('fa-IR', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit'
        });
    }
    
    /**
     * Handle form submission
     */
    async handleSubmit(e) {
        e.preventDefault();
        
        const message = this.messageInput.value.trim();
        
        if (!message) {
            return;
        }
        
        // Disable input while sending
        this.messageInput.disabled = true;
        this.sendBtn.disabled = true;
        this.sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>در حال ارسال...';
        
        try {
            // If WebSocket is connected, use it
            if (this.ws && this.ws.readyState === WebSocket.OPEN) {
                const sent = this.ws.send(JSON.stringify({
                    action: 'send_message',
                    message: message
                }));
                
                if (sent !== false) {
                    // Clear input immediately - message will arrive via WebSocket
                    this.messageInput.value = '';
                    this.showNotification('پیام ارسال شد', 'success');
                    
                    // Re-enable input
                    this.messageInput.disabled = false;
                    this.sendBtn.disabled = false;
                    this.sendBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>ارسال';
                    this.messageInput.focus();
                } else {
                    throw new Error('Failed to send via WebSocket');
                }
            } else {
                // Fallback to AJAX
                const formData = new FormData();
                formData.append('action', 'send');
                formData.append('message', message);
                
                const response = await fetch('chat_api.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Clear input
                    this.messageInput.value = '';
                    
                    // Activity is already updated by API call
                    this.updateActivity();
                    
                    // Immediately add the sent message to chat if we have the data
                    if (data.message_data) {
                        this.addMessageToChat(data.message_data);
                        this.lastMessageId = data.message_id;
                        this.scrollToBottom();
                    } else {
                        // Fallback: update last message ID and poll for new messages
                        this.lastMessageId = data.message_id;
                        this.pollForNewMessages();
                    }
                    
                    // Show success notification
                    this.showNotification('پیام ارسال شد', 'success');
                } else {
                    this.showError(data.error || 'خطا در ارسال پیام');
                }
                
                // Re-enable input
                this.messageInput.disabled = false;
                this.sendBtn.disabled = false;
                this.sendBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>ارسال';
                this.messageInput.focus();
            }
        } catch (error) {
            console.error('Error sending message:', error);
            this.showError('خطا در اتصال به سرور');
            
            // Re-enable input
            this.messageInput.disabled = false;
            this.sendBtn.disabled = false;
            this.sendBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>ارسال';
            this.messageInput.focus();
        }
    }
    
    /**
     * Start polling for new messages
     */
    startPolling() {
        if (this.isPolling) {
            return;
        }
        
        this.isPolling = true;
        
        // Poll every 1 second for fast updates
        this.pollInterval = setInterval(() => {
            this.pollForNewMessages();
        }, 1000);
    }
    
    /**
     * Stop polling
     */
    stopPolling() {
        if (this.pollInterval) {
            clearInterval(this.pollInterval);
            this.pollInterval = null;
        }
        this.isPolling = false;
        this.stopUsersPolling();
    }
    
    /**
     * Poll for new messages
     */
    async pollForNewMessages() {
        try {
            // Update activity every time we poll for messages - keeps user online
            // This ensures user stays online as long as they're actively using chat
            this.updateActivity();
            
            const response = await fetch(`chat_api.php?action=get_new_messages&last_message_id=${this.lastMessageId}`);
            
            // Check if response is JSON
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                // Silently fail - will retry on next poll
                return;
            }
            
            const data = await response.json();
            
            if (data.success && data.has_new) {
                data.messages.forEach(message => {
                    this.addMessageToChat(message);
                    this.lastMessageId = Math.max(this.lastMessageId, message.id);
                });
                
                // Scroll to bottom if user is near bottom
                if (this.isNearBottom()) {
                    this.scrollToBottom();
                }
            }
        } catch (error) {
            // Silently fail for polling - will retry on next poll
            if (error instanceof SyntaxError) {
                // JSON parse error - might be HTML error page
                console.warn('Polling error (will retry):', error);
            }
        }
    }
    
    /**
     * Check if user is near bottom of chat
     */
    isNearBottom() {
        const container = this.messageContainer;
        const threshold = 100; // pixels from bottom
        return container.scrollHeight - container.scrollTop - container.clientHeight < threshold;
    }
    
    /**
     * Scroll to bottom of chat
     */
    scrollToBottom() {
        this.messageContainer.scrollTop = this.messageContainer.scrollHeight;
    }
    
    /**
     * Update online status (simplified - shows message count)
     */
    updateOnlineStatus() {
        const messageCount = this.messageContainer.children.length;
        if (messageCount > 0) {
            this.onlineUsersEl.textContent = `${messageCount} پیام در چت`;
        } else {
            this.onlineUsersEl.textContent = 'در حال بارگذاری...';
        }
    }
    
    /**
     * Load users list
     */
    async loadUsers() {
        try {
            const response = await fetch('chat_api.php?action=get_users');
            
            // Check if response is JSON
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                // Silently fail - table might not exist yet
                if (this.usersListEl) {
                    const loadingEl = this.usersListEl.querySelector('.users-loading');
                if (loadingEl) {
                    loadingEl.innerHTML = `
                        <p class="text-light small" style="opacity: 0.7;">لطفا جدول online_users را ایجاد کنید</p>
                    `;
                }
                }
                return;
            }
            
            const data = await response.json();
            
            if (data.success) {
                this.displayUsers(data.users);
                this.updateUsersCount(data.online_count, data.total_count);
            } else {
                // Show error in users list
                if (this.usersListEl) {
                    const loadingEl = this.usersListEl.querySelector('.users-loading');
                    if (loadingEl) {
                        loadingEl.innerHTML = `
                            <p class="text-light small" style="opacity: 0.7;">${data.error || 'خطا در بارگذاری'}</p>
                        `;
                    }
                }
            }
        } catch (error) {
            console.error('Error loading users:', error);
            // Silently fail - will retry on next poll
            if (error instanceof SyntaxError && this.usersListEl) {
                const loadingEl = this.usersListEl.querySelector('.users-loading');
                if (loadingEl) {
                    loadingEl.innerHTML = `
                        <p class="text-light small" style="opacity: 0.7;">لطفا جدول online_users را ایجاد کنید</p>
                    `;
                }
            }
        }
    }
    
    /**
     * Display users in sidebar
     */
    displayUsers(users) {
        if (!this.usersListEl) return;
        
        // Remove loading indicator
        const loadingEl = this.usersListEl.querySelector('.users-loading');
        if (loadingEl) {
            loadingEl.remove();
        }
        
        // Clear existing users
        this.usersListEl.innerHTML = '';
        
        // Separate online and offline users
        const onlineUsers = users.filter(u => u.is_online);
        const offlineUsers = users.filter(u => !u.is_online);
        
        // Display online users first
        if (onlineUsers.length > 0) {
            const onlineSection = document.createElement('div');
            onlineSection.className = 'users-section';
            onlineSection.innerHTML = `
                <div class="users-section-header">
                    <i class="fas fa-circle text-success me-2"></i>
                    <span>آنلاین (${onlineUsers.length})</span>
                </div>
            `;
            
            const onlineList = document.createElement('div');
            onlineList.className = 'users-items';
            onlineUsers.forEach(user => {
                onlineList.appendChild(this.createUserItem(user));
            });
            onlineSection.appendChild(onlineList);
            this.usersListEl.appendChild(onlineSection);
        }
        
        // Display offline users
        if (offlineUsers.length > 0) {
            const offlineSection = document.createElement('div');
            offlineSection.className = 'users-section';
            offlineSection.innerHTML = `
                <div class="users-section-header">
                    <i class="fas fa-circle text-light me-2" style="opacity: 0.5;"></i>
                    <span>آفلاین (${offlineUsers.length})</span>
                </div>
            `;
            
            const offlineList = document.createElement('div');
            offlineList.className = 'users-items';
            offlineUsers.forEach(user => {
                offlineList.appendChild(this.createUserItem(user));
            });
            offlineSection.appendChild(offlineList);
            this.usersListEl.appendChild(offlineSection);
        }
        
        // If no users
        if (users.length === 0) {
            this.usersListEl.innerHTML = `
                <div class="users-empty text-center py-4">
                    <i class="fas fa-user-slash text-light mb-2" style="font-size: 2rem; opacity: 0.5;"></i>
                    <p class="text-light mb-0" style="opacity: 0.7;">کاربری یافت نشد</p>
                </div>
            `;
        }
    }
    
    /**
     * Create user item element
     */
    createUserItem(user) {
        const isCurrentUser = user.id == currentUserId;
        const userEl = document.createElement('div');
        userEl.className = `user-item ${isCurrentUser ? 'current-user' : ''} ${user.is_online ? 'online' : 'offline'}`;
        userEl.dataset.userId = user.id;
        
        userEl.innerHTML = `
            <div class="user-avatar">
                <i class="fas fa-user"></i>
                <span class="user-status ${user.is_online ? 'status-online' : 'status-offline'}"></span>
            </div>
            <div class="user-info">
                <div class="user-name">${this.escapeHtml(user.username)}${isCurrentUser ? ' (شما)' : ''}</div>
            </div>
        `;
        
        return userEl;
    }
    
    /**
     * Update users count
     */
    updateUsersCount(onlineCount, totalCount) {
        if (this.usersCountEl) {
            this.usersCountEl.textContent = `${onlineCount} آنلاین از ${totalCount} کاربر`;
        }
        if (this.onlineUsersEl) {
            this.onlineUsersEl.textContent = `${onlineCount} کاربر آنلاین`;
        }
    }
    
    /**
     * Start polling for users updates
     */
    startUsersPolling() {
        // Poll every 2 seconds for very fast updates of user status
        // Update activity AND load users list simultaneously
        this.usersPollInterval = setInterval(() => {
            // Update activity to keep user online (fire and forget)
            this.updateActivity();
            
            // Load users list to show all online/offline users
            this.loadUsers();
        }, 2000);
    }
    
    /**
     * Stop polling for users
     */
    stopUsersPolling() {
        if (this.usersPollInterval) {
            clearInterval(this.usersPollInterval);
            this.usersPollInterval = null;
        }
    }
    
    /**
     * Update user activity
     */
    async updateActivity() {
        try {
            const response = await fetch('chat_api.php?action=update_activity');
            if (!response.ok) {
                console.warn('Activity update response not OK:', response.status);
            }
        } catch (error) {
            console.error('Error updating activity:', error);
        }
    }
    
    /**
     * Disconnect (when leaving chatroom)
     */
    disconnect() {
        // If WebSocket is connected, send leave message
        if (this.ws && this.ws.readyState === WebSocket.OPEN) {
            try {
                this.ws.send(JSON.stringify({
                    action: 'leave'
                }));
                this.ws.close();
            } catch (error) {
                // Silent fail
            }
        }
        
        // Also notify via AJAX as fallback
        try {
            if (navigator.sendBeacon) {
                const formData = new FormData();
                formData.append('action', 'set_offline');
                navigator.sendBeacon('chat_api.php', formData);
            } else {
                fetch('chat_api.php?action=set_offline', {
                    method: 'POST',
                    body: new FormData()
                }).catch(() => {});
            }
        } catch (error) {
            // Silent fail
        }
        
        // Stop all polling
        this.stopPolling();
        this.stopUsersPolling();
        this.stopWebSocketPing();
    }
    
    /**
     * Show error message
     */
    showError(message) {
        this.showNotification(message, 'error');
    }
    
    /**
     * Show notification
     */
    showNotification(message, type = 'info') {
        // Remove existing notifications
        const existing = document.querySelector('.chat-notification');
        if (existing) {
            existing.remove();
        }
        
        const notification = document.createElement('div');
        notification.className = `chat-notification chat-notification-${type}`;
        notification.textContent = message;
        
        document.querySelector('.chat-container').insertBefore(
            notification,
            document.querySelector('.chat-messages')
        );
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    /**
     * Escape HTML to prevent XSS
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

// Store global instance for WebSocket fallback
let chatRoomInstance = null;

// Initialize chat when page loads
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('chatMessages')) {
        chatRoomInstance = new ChatRoom();
        window.chatRoomInstance = chatRoomInstance; // For WebSocket fallback
    }
});

