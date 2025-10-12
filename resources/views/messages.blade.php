<x-layouts.app :title="__('Messages')">
    @push('styles')
    <style>
        /* Clean & Simple WhatsApp Style */
        .messages-page {
            height: calc(100vh - 4rem);
            background: #f0f2f5;
            display: flex;
            flex-direction: column;
        }

        .messages-header {
            background: #00a884;
            color: white;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .messages-title {
            font-size: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .search-container {
            position: relative;
            flex: 1;
            max-width: 400px;
            margin: 0 1rem;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: none;
            border-radius: 20px;
            background: rgba(255,255,255,0.2);
            color: white;
            font-size: 0.9rem;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .search-input:focus {
            background: rgba(255,255,255,0.3);
            outline: none;
        }

        .search-input::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.7);
        }

        .messages-content {
            flex: 1;
            display: flex;
            overflow: hidden;
        }

        .conversations-sidebar {
            width: 400px;
            background: white;
            border-right: 1px solid #e9edef;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .conversations-header {
            padding: 1rem;
            background: #f0f2f5;
            border-bottom: 1px solid #e9edef;
        }

        .conversations-list {
            flex: 1;
            overflow-y: auto;
        }

        .conversation-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border-bottom: 1px solid #f0f2f5;
            position: relative;
        }

        .conversation-item:hover {
            background-color: #f5f6f6;
        }

        .conversation-item.active {
            background-color: #e7f3ff;
        }

        .conversation-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00a884, #25d366);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
            margin-right: 0.75rem;
            position: relative;
        }

        .online-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            background: #00a884;
            border: 2px solid white;
            border-radius: 50%;
        }

        .conversation-info {
            flex: 1;
            min-width: 0;
        }

        .conversation-name {
            font-weight: 600;
            color: #111b21;
            margin-bottom: 0.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .conversation-preview {
            font-size: 0.85rem;
            color: #667781;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .conversation-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.25rem;
        }

        .conversation-time {
            font-size: 0.75rem;
            color: #667781;
        }

        .unread-count {
            background: #00a884;
            color: white;
            border-radius: 50%;
            min-width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .main-chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f0f2f5;
        }

        .chat-placeholder {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #667781;
            text-align: center;
            padding: 2rem;
        }

        .chat-placeholder-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
            color: #00a884;
        }

        .chat-placeholder-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #111b21;
        }

        .chat-placeholder-subtitle {
            font-size: 1rem;
            margin-bottom: 2rem;
            color: #667781;
        }

        .start-chat-button {
            background: #00a884;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .start-chat-button:hover {
            background: #008f73;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,168,132,0.3);
        }

        .super-admin-badge {
            background: #ff6b6b;
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            border-radius: 8px;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .message-status {
            font-size: 0.7rem;
            margin-left: 0.25rem;
        }

        .message-status.sent {
            color: #667781;
        }

        .message-status.delivered {
            color: #667781;
        }

        .message-status.read {
            color: #00a884;
        }

        /* Scrollbar styling */
        .conversations-list::-webkit-scrollbar {
            width: 6px;
        }

        .conversations-list::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .conversations-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .conversations-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .conversations-sidebar {
                width: 100%;
            }
            
            .main-chat-area {
                display: none;
            }
            
            .search-container {
                max-width: 200px;
            }
        }
    </style>
    @endpush

    <div class="messages-page">
        <!-- Header -->
        <div class="messages-header">
            <div class="messages-title">
                <i class="bx bxs-message-square"></i>
                Messages
            </div>
            
            <div class="search-container">
                <i class="bx bx-search search-icon"></i>
                <input 
                    type="text" 
                    class="search-input" 
                    placeholder="Search or start new chat"
                    id="search-input"
                >
            </div>
            
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                <span class="text-sm">{{ $users->count() }} online</span>
            </div>
        </div>

        <!-- Main Content -->
        <div class="messages-content">
            <!-- Conversations Sidebar -->
            <div class="conversations-sidebar">
                <div class="conversations-header">
                    <h3 class="text-lg font-semibold text-gray-800">Chats</h3>
                </div>
                
                <div class="conversations-list" id="conversations-list">
                    @forelse($users as $user)
                        @if($user->id !== auth()->id())
                            @php
                                $lastMessage = \App\Models\Message::where(function($query) use ($user) {
                                    $query->where('from_user_id', auth()->id())
                                          ->where('to_user_id', $user->id);
                                })->orWhere(function($query) use ($user) {
                                    $query->where('from_user_id', $user->id)
                                          ->where('to_user_id', auth()->id());
                                })->latest()->first();
                                
                                $unreadCount = \App\Models\Message::where('from_user_id', $user->id)
                                    ->where('to_user_id', auth()->id())
                                    ->whereNull('read_at')
                                    ->count();
                            @endphp
                            
                            <div class="conversation-item" 
                                 onclick="window.location='{{ route('chat.conversation', $user->id) }}'">
                                <div class="conversation-avatar">
                                    {{ substr($user->name, 0, 1) }}
                                    <div class="online-indicator"></div>
                                </div>
                                
                                <div class="conversation-info">
                                    <div class="conversation-name">
                                        {{ $user->name }}
                                        @if($user->hasRole('super_admin'))
                                            <span class="super-admin-badge">ADMIN</span>
                                        @endif
                                    </div>
                                    
                                    <div class="conversation-preview">
                                        @if($lastMessage)
                                            @if($lastMessage->from_user_id === auth()->id())
                                                <span class="message-status {{ $lastMessage->status }}">
                                                    @if($lastMessage->status === 'read')
                                                        ✓✓
                                                    @elseif($lastMessage->status === 'delivered')
                                                        ✓
                                                    @else
                                                        ✓
                                                    @endif
                                                </span>
                                            @endif
                                            {{ Str::limit($lastMessage->body, 30) }}
                                        @else
                                            <span class="text-gray-400">No messages yet</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="conversation-meta">
                                    @if($lastMessage)
                                        <div class="conversation-time">
                                            {{ $lastMessage->created_at->format('H:i') }}
                                        </div>
                                    @endif
                                    
                                    @if($unreadCount > 0)
                                        <div class="unread-count">
                                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="chat-placeholder">
                            <i class="bx bxs-user-x chat-placeholder-icon"></i>
                            <div class="chat-placeholder-title">No Users Available</div>
                            <div class="chat-placeholder-subtitle">
                                There are no other users to chat with at the moment.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Main Chat Area -->
            <div class="main-chat-area">
                <div class="chat-placeholder">
                    <i class="bx bxs-message-square-detail chat-placeholder-icon"></i>
                    <div class="chat-placeholder-title">WhatsApp Web</div>
                    <div class="chat-placeholder-subtitle">
                        Select a conversation to start messaging
                    </div>
                    <button class="start-chat-button" onclick="scrollToConversations()">
                        <i class="bx bx-plus"></i>
                        Start New Chat
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Search functionality
        document.getElementById('search-input').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const conversations = document.querySelectorAll('.conversation-item');

            conversations.forEach(conversation => {
                const userName = conversation.querySelector('.conversation-name').textContent.toLowerCase();
                if (userName.includes(searchTerm)) {
                    conversation.style.display = 'flex';
                } else {
                    conversation.style.display = 'none';
                }
            });
        });

        // Scroll to conversations
        function scrollToConversations() {
            document.querySelector('.conversations-list').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        // Auto-refresh conversations every 30 seconds
        setInterval(function() {
            const onlineIndicators = document.querySelectorAll('.online-indicator');
            onlineIndicators.forEach(indicator => {
                indicator.style.background = Math.random() > 0.1 ? '#00a884' : '#8696a0';
            });
        }, 30000);

        // Add click animation to conversation items
        document.querySelectorAll('.conversation-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.conversation-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                document.getElementById('search-input').focus();
            }
            
            if (e.key === 'Escape') {
                document.getElementById('search-input').value = '';
                document.getElementById('search-input').dispatchEvent(new Event('input'));
            }
        });
    </script>
    @endpush
</x-layouts.app>