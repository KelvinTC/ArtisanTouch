<template>
    <div class="messaging-system">
        <div class="messaging-header">
            <h2><i class="fas fa-comments"></i> Messages</h2>
            <div class="message-stats">
                <span class="unread-count">{{ unreadCount }} unread</span>
            </div>
        </div>

        <div class="messaging-container">
            <!-- Conversations List -->
            <div class="conversations-list">
                <div class="conversations-header">
                    <h3>Conversations</h3>
                    <button @click="refreshConversations" class="refresh-btn">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                
                <div v-if="conversations.length > 0" class="conversations">
                    <div v-for="conversation in conversations" 
                         :key="conversation.id"
                         :class="['conversation-item', { 'active': selectedConversation?.id === conversation.id, 'unread': conversation.unread_count > 0 }]"
                         @click="selectConversation(conversation)">
                        <div class="conversation-avatar">
                            {{ getInitials(conversation.other_user?.name) }}
                        </div>
                        <div class="conversation-info">
                            <div class="conversation-name">{{ conversation.other_user?.name }}</div>
                            <div class="conversation-preview">{{ conversation.last_message?.content || 'No messages yet' }}</div>
                        </div>
                        <div class="conversation-meta">
                            <span class="conversation-time">{{ formatTime(conversation.last_message?.created_at) }}</span>
                            <span v-if="conversation.unread_count > 0" class="unread-badge">{{ conversation.unread_count }}</span>
                        </div>
                    </div>
                </div>
                
                <div v-else class="no-conversations">
                    <i class="fas fa-comment-slash"></i>
                    <p>No conversations yet</p>
                </div>
            </div>

            <!-- Chat Area -->
            <div class="chat-area">
                <div v-if="selectedConversation" class="chat-container">
                    <!-- Chat Header -->
                    <div class="chat-header">
                        <div class="chat-user-info">
                            <div class="chat-avatar">
                                {{ getInitials(selectedConversation.other_user?.name) }}
                            </div>
                            <div>
                                <h3>{{ selectedConversation.other_user?.name }}</h3>
                                <p>{{ selectedConversation.other_user?.email }}</p>
                            </div>
                        </div>
                        <div class="chat-actions">
                            <button @click="viewProfile(selectedConversation.other_user)" class="btn-secondary">
                                <i class="fas fa-user"></i> Profile
                            </button>
                        </div>
                    </div>

                    <!-- Messages -->
                    <div class="messages-container" ref="messagesContainer">
                        <div v-for="message in messages" 
                             :key="message.id"
                             :class="['message', { 'sent': message.sender_id === currentUserId, 'received': message.sender_id !== currentUserId }]">
                            <div class="message-content">
                                {{ message.content }}
                            </div>
                            <div class="message-time">
                                {{ formatDateTime(message.created_at) }}
                            </div>
                        </div>
                        <div v-if="messages.length === 0" class="no-messages">
                            <p>Start the conversation by sending a message below.</p>
                        </div>
                    </div>

                    <!-- Message Input -->
                    <div class="message-input-area">
                        <form @submit.prevent="sendMessage" class="message-form">
                            <textarea v-model="newMessage" 
                                    placeholder="Type your message..." 
                                    rows="2"
                                    @keypress.enter.prevent="sendMessage"
                                    required></textarea>
                            <button type="submit" class="send-btn" :disabled="!newMessage.trim()">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
                
                <div v-else class="no-chat-selected">
                    <i class="fas fa-comments"></i>
                    <h3>Select a conversation</h3>
                    <p>Choose a conversation from the list to start messaging</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "MessagingSystem",
    data() {
        return {
            conversations: [],
            selectedConversation: null,
            messages: [],
            newMessage: '',
            currentUserId: window.user?.id,
            unreadCount: 0
        }
    },
    mounted() {
        this.loadConversations();
        // Auto-refresh conversations every 30 seconds
        setInterval(this.loadConversations, 30000);
    },
    methods: {
        async loadConversations() {
            try {
                const response = await axios.get('/api/artisan/conversations');
                console.log('Conversations API response:', response.data);
                
                // Extract conversations from the response structure
                if (response.data && response.data.body && response.data.body.conversations) {
                    this.conversations = response.data.body.conversations;
                } else if (response.data && response.data.body) {
                    this.conversations = Array.isArray(response.data.body) ? response.data.body : [];
                } else {
                    this.conversations = [];
                }
                
                this.unreadCount = this.conversations.reduce((sum, conv) => sum + (conv.unread_count || 0), 0);
                console.log('Loaded conversations:', this.conversations);
            } catch (error) {
                console.error('Error loading conversations:', error);
            }
        },
        async selectConversation(conversation) {
            this.selectedConversation = conversation;
            await this.loadMessages(conversation.id);
            await this.markAsRead(conversation.id);
        },
        async loadMessages(conversationId) {
            try {
                const response = await axios.get(`/api/artisan/conversations/${conversationId}/messages`);
                console.log('Messages API response:', response.data);
                
                // Extract messages from the response structure
                if (response.data && response.data.body && response.data.body.messages) {
                    this.messages = response.data.body.messages;
                } else if (response.data && response.data.body) {
                    this.messages = Array.isArray(response.data.body) ? response.data.body : [];
                } else {
                    this.messages = [];
                }
                
                console.log('Loaded messages:', this.messages);
                this.$nextTick(() => {
                    this.scrollToBottom();
                });
            } catch (error) {
                console.error('Error loading messages:', error);
            }
        },
        async sendMessage() {
            if (!this.newMessage.trim() || !this.selectedConversation) return;

            try {
                const messageData = {
                    receiver_id: this.selectedConversation.other_user.id,
                    content: this.newMessage.trim()
                };

                const response = await axios.post('/api/artisan/messages', messageData);
                
                if (response.data.success) {
                    // Extract the new message from the response
                    const newMessage = response.data.body && response.data.body.message 
                        ? response.data.body.message 
                        : response.data.body;
                    this.messages.push(newMessage);
                    this.newMessage = '';
                    this.$nextTick(() => {
                        this.scrollToBottom();
                    });
                    // Refresh conversations to update last message
                    this.loadConversations();
                }
            } catch (error) {
                console.error('Error sending message:', error);
                window.Swal.fire('Error!', 'Failed to send message', 'error');
            }
        },
        async markAsRead(conversationId) {
            try {
                await axios.put(`/api/artisan/conversations/${conversationId}/mark-read`);
                // Update local conversation unread count
                const conversation = this.conversations.find(c => c.id === conversationId);
                if (conversation) {
                    conversation.unread_count = 0;
                }
                this.unreadCount = this.conversations.reduce((sum, conv) => sum + (conv.unread_count || 0), 0);
            } catch (error) {
                console.error('Error marking as read:', error);
            }
        },
        refreshConversations() {
            this.loadConversations();
            if (this.selectedConversation) {
                this.loadMessages(this.selectedConversation.id);
            }
        },
        viewProfile(user) {
            this.$router.push(`/users/${user.id}/profile`);
        },
        scrollToBottom() {
            const container = this.$refs.messagesContainer;
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        },
        getInitials(name) {
            if (!name) return 'U';
            return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
        },
        formatTime(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            const now = new Date();
            const diffMs = now - date;
            const diffDays = Math.floor(diffMs / (24 * 60 * 60 * 1000));
            
            if (diffDays === 0) {
                return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            } else if (diffDays === 1) {
                return 'Yesterday';
            } else if (diffDays < 7) {
                return date.toLocaleDateString([], { weekday: 'short' });
            } else {
                return date.toLocaleDateString([], { month: 'short', day: 'numeric' });
            }
        },
        formatDateTime(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            return date.toLocaleString([], { 
                month: 'short', 
                day: 'numeric', 
                hour: '2-digit', 
                minute: '2-digit' 
            });
        }
    }
}
</script>

<style scoped>
.messaging-system {
    padding: 20px;
    height: calc(100vh - 140px);
    display: flex;
    flex-direction: column;
}

.messaging-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.messaging-header h2 {
    color: #333;
    margin: 0;
}

.unread-count {
    background: #ff9800;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.messaging-container {
    display: flex;
    height: 100%;
    gap: 20px;
}

.conversations-list {
    width: 300px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
}

.conversations-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.conversations-header h3 {
    margin: 0;
    color: #333;
}

.refresh-btn {
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    padding: 5px;
    border-radius: 3px;
    transition: all 0.3s ease;
}

.refresh-btn:hover {
    color: #ff9800;
    background: rgba(255, 152, 0, 0.1);
}

.conversations {
    flex: 1;
    overflow-y: auto;
}

.conversation-item {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.3s ease;
}

.conversation-item:hover {
    background: #f8f9fa;
}

.conversation-item.active {
    background: rgba(255, 152, 0, 0.1);
    border-right: 3px solid #ff9800;
}

.conversation-item.unread {
    background: rgba(255, 152, 0, 0.05);
}

.conversation-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ff9800;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin-right: 12px;
}

.conversation-info {
    flex: 1;
    min-width: 0;
}

.conversation-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
}

.conversation-preview {
    font-size: 13px;
    color: #666;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.conversation-meta {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 5px;
}

.conversation-time {
    font-size: 11px;
    color: #999;
}

.unread-badge {
    background: #ff9800;
    color: white;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 10px;
    font-weight: 600;
}

.no-conversations {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    color: #666;
    text-align: center;
}

.no-conversations i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #ddd;
}

.chat-area {
    flex: 1;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
}

.chat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.chat-user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chat-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ff9800;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

.chat-user-info h3 {
    margin: 0;
    color: #333;
}

.chat-user-info p {
    margin: 0;
    font-size: 13px;
    color: #666;
}

.messages-container {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.message {
    max-width: 70%;
    display: flex;
    flex-direction: column;
}

.message.sent {
    align-self: flex-end;
    align-items: flex-end;
}

.message.received {
    align-self: flex-start;
    align-items: flex-start;
}

.message-content {
    padding: 12px 16px;
    border-radius: 18px;
    word-wrap: break-word;
    line-height: 1.4;
}

.message.sent .message-content {
    background: #ff9800;
    color: white;
}

.message.received .message-content {
    background: #f1f3f4;
    color: #333;
}

.message-time {
    font-size: 11px;
    color: #999;
    margin-top: 4px;
}

.no-messages {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #666;
}

.message-input-area {
    padding: 20px;
    border-top: 1px solid #eee;
}

.message-form {
    display: flex;
    gap: 10px;
    align-items: flex-end;
}

.message-form textarea {
    flex: 1;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 20px;
    resize: none;
    font-family: inherit;
    font-size: 14px;
}

.message-form textarea:focus {
    outline: none;
    border-color: #ff9800;
}

.send-btn {
    padding: 12px;
    background: #ff9800;
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.send-btn:hover {
    background: #f57c00;
}

.send-btn:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.no-chat-selected {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #666;
    text-align: center;
}

.no-chat-selected i {
    font-size: 4rem;
    margin-bottom: 20px;
    color: #ddd;
}

.btn-secondary {
    padding: 8px 16px;
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: #545b62;
}

@media (max-width: 768px) {
    .messaging-container {
        flex-direction: column;
        height: auto;
    }
    
    .conversations-list {
        width: 100%;
        height: 300px;
    }
    
    .chat-area {
        height: 400px;
    }
}
</style>