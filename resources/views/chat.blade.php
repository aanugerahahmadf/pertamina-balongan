<x-layouts.app :title="__('Chat')">
    @push('styles')
    <style>
        /* Clean & Simple Chat Interface */
        .chat-container {
            display: grid;
            grid-template-columns: 1fr 3fr;
            gap: 1.5rem;
            height: calc(100vh - 8rem);
            max-height: calc(100vh - 8rem);
        }

        .conversation-list {
            background: white;
            border: 1px solid #e9edef;
            border-radius: 1rem;
            padding: 1rem;
            overflow-y: auto;
            height: 100%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .chat-area {
            display: flex;
            flex-direction: column;
            background: white;
            border: 1px solid #e9edef;
            border-radius: 1rem;
            height: 100%;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .chat-header {
            padding: 1rem;
            border-bottom: 1px solid #e9edef;
            display: flex;
            align-items: center;
            background: #f0f2f5;
            border-radius: 1rem 1rem 0 0;
        }

        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            background: #f0f2f5;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%2300a884' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .message {
            max-width: 70%;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            border-radius: 1rem;
            position: relative;
            word-wrap: break-word;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
        }

        .message.sent {
            align-self: flex-end;
            background: #00a884;
            color: white;
            border-bottom-right-radius: 0.25rem;
        }

        .message.received {
            align-self: flex-start;
            background: white;
            color: #111b21;
            border-bottom-left-radius: 0.25rem;
            border: 1px solid #e9edef;
        }

        .message:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .message-content {
            line-height: 1.4;
        }

        .message-time {
            font-size: 0.75rem;
            opacity: 0.7;
            margin-top: 0.25rem;
            text-align: right;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.25rem;
        }

        .message-status {
            display: inline-block;
            font-size: 0.7rem;
        }

        .message-status.sent { color: rgba(255, 255, 255, 0.6); }
        .message-status.delivered { color: rgba(255, 255, 255, 0.8); }
        .message-status.read { color: #4ade80; }

        .input-area {
            padding: 1rem;
            border-top: 1px solid #e9edef;
            display: flex;
            gap: 0.5rem;
            background: white;
            border-radius: 0 0 1rem 1rem;
        }

        .message-input-container {
            flex: 1;
            background: #f0f2f5;
            border: 1px solid #e9edef;
            border-radius: 1.5rem;
            display: flex;
            align-items: center;
            padding: 0 1rem;
            position: relative;
            transition: all 0.3s ease;
        }

        .message-input-container:focus-within {
            border-color: #00a884;
            box-shadow: 0 0 0 2px rgba(0,168,132,0.2);
        }

        .message-input {
            flex: 1;
            padding: 0.75rem 0;
            color: #111b21;
            outline: none;
            background: transparent;
            border: none;
            font-size: 1rem;
            resize: none;
            max-height: 120px;
            min-height: 20px;
        }

        .message-input::placeholder {
            color: #667781;
        }

        .action-button {
            background: none;
            border: none;
            color: #00a884;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.2s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-button:hover {
            background: rgba(0,168,132,0.1);
            transform: scale(1.1);
        }

        .send-button {
            background: #00a884;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .send-button:hover {
            background: #008f73;
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0,168,132,0.3);
        }

        .send-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .send-button i {
            font-size: 1.25rem;
            color: white;
        }

        .conversation-item {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            border-radius: 0.75rem;
            margin-bottom: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .conversation-item:hover {
            background: #f0f2f5;
        }

        .conversation-item.active {
            background: #e7f3ff;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00a884, #25d366);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 0.75rem;
            font-size: 1.25rem;
            color: white;
            position: relative;
        }

        .online-indicator {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 12px;
            height: 12px;
            background: #00a884;
            border: 2px solid white;
            border-radius: 50%;
        }

        .typing-indicator {
            display: flex;
            align-items: center;
            padding: 0.5rem 1rem;
            background: white;
            border-radius: 1rem;
            margin-bottom: 1rem;
            align-self: flex-start;
            font-size: 0.875rem;
            color: #667781;
            border: 1px solid #e9edef;
        }

        .typing-dots {
            display: flex;
            margin-left: 0.5rem;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background: #00a884;
            border-radius: 50%;
            margin: 0 2px;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-5px); }
        }

        .conversation-info {
            flex: 1;
        }

        .conversation-name {
            font-weight: bold;
            font-size: 1.1rem;
            color: #111b21;
        }

        .conversation-status {
            font-size: 0.8rem;
            color: #667781;
        }

        .search-container {
            padding: 0.5rem;
            margin-bottom: 1rem;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem;
            border-radius: 1rem;
            border: 1px solid #e9edef;
            background: #f0f2f5;
            color: #111b21;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #00a884;
            background: white;
        }

        .search-input::placeholder {
            color: #667781;
        }

        .header-action {
            background: none;
            border: none;
            color: #667781;
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.2s ease;
            margin-left: 0.5rem;
        }

        .header-action:hover {
            background: #f0f2f5;
            color: #00a884;
        }

        .message-date-divider {
            text-align: center;
            margin: 1rem 0;
            position: relative;
        }

        .message-date-divider span {
            background: white;
            color: #667781;
            padding: 0.25rem 1rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            border: 1px solid #e9edef;
        }

        .message-date-divider:before {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e9edef;
            z-index: -1;
        }

        /* Scrollbar styling */
        .messages-container::-webkit-scrollbar {
            width: 6px;
        }

        .messages-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .messages-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .messages-container::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        @media (max-width: 1024px) {
            .chat-container {
                grid-template-columns: 1fr;
            }

            .conversation-list {
                display: none;
            }
        }
    </style>
    @endpush

    <div class="max-w-screen-xl mx-auto px-6 py-6">
        <div class="chat-container">
            <!-- Conversation List -->
            <div class="conversation-list">
                <div class="search-container">
                    <input type="text" class="search-input" placeholder="Search chats..." id="chat-search">
                </div>
                <h2 class="text-xl font-bold mb-4 text-gray-800">Chats</h2>
                @foreach($users as $user)
                    @if($user->id !== auth()->id())
                        <div class="conversation-item {{ (isset($selectedUser) && $selectedUser->id === $user->id) ? 'active' : '' }}"
                             onclick="window.location='{{ route('chat.conversation', $user->id) }}'">
                            <div class="user-avatar">
                                {{ substr($user->name, 0, 1) }}
                                <div class="online-indicator"></div>
                            </div>
                            <div class="conversation-info">
                                <div class="conversation-name">{{ $user->name }}</div>
                                @if($user->hasRole('super_admin'))
                                    <span class="text-xs text-red-500 font-semibold">Super Admin</span>
                                @endif
                                <div class="conversation-status">Online</div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Chat Area -->
            <div class="chat-area">
                <!-- Chat Header -->
                @if(isset($selectedUser))
                    <div class="chat-header">
                        <div class="user-avatar mr-3">
                            {{ substr($selectedUser->name, 0, 1) }}
                            <div class="online-indicator"></div>
                        </div>
                        <div class="conversation-info">
                            <div class="conversation-name">{{ $selectedUser->name }}</div>
                            <div class="conversation-status">Online</div>
                        </div>
                        <div class="ml-auto flex gap-1">
                            <button class="header-action">
                                <i class="bx bx-phone"></i>
                            </button>
                            <button class="header-action">
                                <i class="bx bx-video"></i>
                            </button>
                            <button class="header-action">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                        </div>
                    </div>
                @else
                    <div class="chat-header">
                        <h3 class="font-bold text-gray-800">Select a conversation</h3>
                    </div>
                @endif

                <!-- Messages Container -->
                <div class="messages-container" id="messages-container">
                    @if(isset($selectedUser) && $messages)
                        <!-- Date divider -->
                        <div class="message-date-divider">
                            <span>Today</span>
                        </div>

                        @forelse($messages as $message)
                            <div class="message {{ $message->from_user_id === auth()->id() ? 'sent' : 'received' }}" data-message-id="{{ $message->id }}">
                                <!-- Regular text message -->
                                <div class="message-content">
                                    {{ $message->body }}
                                    @if($message->isEdited())
                                        <span class="text-xs opacity-70 italic">(edited)</span>
                                    @endif
                                </div>

                                <!-- Message time and status -->
                                <div class="message-time">
                                    {{ $message->created_at->format('H:i') }}
                                    @if($message->from_user_id === auth()->id())
                                        <span class="message-status {{ $message->status }}">
                                            @if($message->status === 'read')
                                                ✓✓
                                            @elseif($message->status === 'delivered')
                                                ✓
                                            @else
                                                ✓
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-gray-500 py-8">
                                <i class="bx bxs-message-rounded text-4xl mb-2"></i>
                                <p>No messages yet. Start a conversation!</p>
                            </div>
                        @endforelse

                        <!-- Typing indicator (hidden by default) -->
                        <div class="typing-indicator" id="typing-indicator" style="display: none;">
                            <span id="typing-user"></span>
                            <div class="typing-dots">
                                <div class="typing-dot"></div>
                                <div class="typing-dot"></div>
                                <div class="typing-dot"></div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-center h-full">
                            <div class="text-center text-gray-500">
                                <i class="bx bxs-message-rounded text-4xl mb-2"></i>
                                <p>Select a conversation to start chatting</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Input Area -->
                @if(isset($selectedUser))
                    <div class="input-area">
                        <button class="action-button" id="attachment-btn" title="Attach">
                            <i class="bx bx-plus-circle"></i>
                        </button>
                        <div class="message-input-container">
                            <input
                                type="text"
                                id="message-input"
                                class="message-input"
                                placeholder="Type a message..."
                                autocomplete="off"
                            >
                        </div>
                        <button class="send-button" id="send-button" disabled>
                            <i class="bx bxs-send"></i>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Set up variables
        window.AppUserId = {{ auth()->id() ?? 'null' }};
        window.SelectedUserId = {{ isset($selectedUser) ? $selectedUser->id : 'null' }};

        // Typing timeout variables
        let typingTimer;
        let isTyping = false;
        const TYPING_INTERVAL = 2000; // 2 seconds

        // DOM elements
        const messageInput = document.getElementById('message-input');
        const sendButton = document.getElementById('send-button');
        const messagesContainer = document.getElementById('messages-container');
        const typingIndicator = document.getElementById('typing-indicator');
        const typingUser = document.getElementById('typing-user');
        const attachmentBtn = document.getElementById('attachment-btn');

        // Auto-scroll to bottom of messages
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        // Enable/disable send button based on input
        if (messageInput && sendButton) {
            messageInput.addEventListener('input', function() {
                sendButton.disabled = this.value.trim() === '';
                // Auto-resize textarea
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 120) + 'px';
            });
        }

        // Send message function
        function sendMessage() {
            const message = messageInput.value.trim();
            if (!message || !window.SelectedUserId) return;

            // Disable button during send
            sendButton.disabled = true;

            // Send message via AJAX
            fetch('{{ route('messages.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    to_user_id: window.SelectedUserId,
                    body: message
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Clear input
                    messageInput.value = '';
                    messageInput.style.height = 'auto';
                    sendButton.disabled = true;
                    // Append new message to UI
                    appendMessageToUI(data.message, true);
                }
            })
            .catch(error => {
                console.error('Error sending message:', error);
                alert('Failed to send message. Please try again.');
            })
            .finally(() => {
                sendButton.disabled = messageInput.value.trim() === '';
            });
        }

        // Append message to UI
        function appendMessageToUI(messageData, isSent) {
            if (!messagesContainer) return;

            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${isSent ? 'sent' : 'received'}`;
            messageDiv.setAttribute('data-message-id', messageData.id);

            // Format time
            const messageTime = new Date(messageData.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});

            messageDiv.innerHTML = `
                <div class="message-content">
                    ${messageData.body}
                </div>
                <div class="message-time">
                    ${messageTime}
                    ${isSent ? '<span class="message-status">✓</span>' : ''}
                </div>
            `;

            // Insert before typing indicator or at the end
            if (typingIndicator && typingIndicator.style.display !== 'none') {
                messagesContainer.insertBefore(messageDiv, typingIndicator);
            } else {
                messagesContainer.appendChild(messageDiv);
            }

            // Scroll to bottom
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        // Delete message function
        function deleteMessage(messageId) {
            if (confirm('Are you sure you want to delete this message?')) {
                fetch(`/messages/${messageId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove message from UI
                        const messageElement = document.querySelector(`[data-message-id="${messageId}"]`);
                        if (messageElement) {
                            messageElement.remove();
                        }
                    } else {
                        alert('Failed to delete message.');
                    }
                })
                .catch(error => {
                    console.error('Error deleting message:', error);
                    alert('Failed to delete message. Please try again.');
                });
            }
        }

        // Handle typing events
        function sendTypingIndicator(isTyping) {
            if (!window.SelectedUserId || window.SelectedUserId === 'null') return;

            fetch('{{ route('messages.typing') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    recipient_id: window.SelectedUserId,
                    is_typing: isTyping
                })
            }).catch(error => console.error('Typing indicator error:', error));
        }

        // Attachment button (placeholder for future implementation)
        if (attachmentBtn) {
            attachmentBtn.addEventListener('click', function() {
                alert('Attachment feature will be implemented in a future update.');
            });
        }

        // Event listeners
        if (messageInput && sendButton) {
            // Send message on button click
            sendButton.addEventListener('click', sendMessage);

            // Send message on Enter key (but not Shift+Enter)
            messageInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    if (!sendButton.disabled) {
                        sendMessage();
                    }
                }
            });

            // Typing detection
            messageInput.addEventListener('input', function() {
                // User started typing
                if (!isTyping) {
                    isTyping = true;
                    sendTypingIndicator(true);
                }

                // Reset the typing timer
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function() {
                    isTyping = false;
                    sendTypingIndicator(false);
                }, TYPING_INTERVAL);
            });
        }

        // Realtime events
        window.addEventListener('realtime-message', (ev) => {
            const d = ev.detail;
            if (!d || !d.to_user || String(d.to_user.id) !== String(window.AppUserId)) return;

            // Append received message to UI
            appendMessageToUI({
                id: d.id,
                body: d.body,
                created_at: new Date(),
                from_user_id: d.from_user.id,
                to_user_id: d.to_user.id,
                from_user: d.from_user,
                to_user: d.to_user
            }, false);
        });

        // Realtime: handle typing indicators
        window.addEventListener('user-typing', (ev) => {
            const d = ev.detail;
            if (!d || d.user_id === window.AppUserId) return;

            if (d.is_typing) {
                typingUser.textContent = d.user_name;
                typingIndicator.style.display = 'flex';
            } else {
                typingIndicator.style.display = 'none';
            }

            // Scroll to bottom
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        });

        // Search functionality for chat list
        document.getElementById('chat-search')?.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('.conversation-item').forEach(item => {
                const userName = item.querySelector('.conversation-name').textContent.toLowerCase();
                item.style.display = userName.includes(searchTerm) ? 'flex' : 'none';
            });
        });

        // Mark messages as read when viewing conversation
        function markMessagesAsRead() {
            if (!window.SelectedUserId) return;

            const unreadMessages = document.querySelectorAll('.message.received[data-message-id]');
            const messageIds = Array.from(unreadMessages).map(el => el.getAttribute('data-message-id'));

            if (messageIds.length > 0) {
                fetch('/messages/mark-read', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        message_ids: messageIds
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update message status indicators
                        messageIds.forEach(id => {
                            const messageElement = document.querySelector(`[data-message-id="${id}"]`);
                            const statusElement = messageElement.querySelector('.message-status');
                            if (statusElement) {
                                statusElement.textContent = '✓✓';
                                statusElement.className = 'message-status read';
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Error marking messages as read:', error);
                });
            }
        }

        // Mark messages as read when conversation is viewed
        if (window.SelectedUserId) {
            markMessagesAsRead();
        }
    </script>
    @endpush
</x-layouts.app>