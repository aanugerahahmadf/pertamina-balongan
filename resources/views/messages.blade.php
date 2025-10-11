<x-layouts.app :title="__('Messages')">
    @push('styles')
    <style>
        .message-card {
            transform-style: preserve-3d;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            perspective: 1000px;
            position: relative;
            overflow: hidden;
            margin-bottom: 1rem;
            z-index: 1;
        }

        .message-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
            z-index: -1;
        }

        .message-card:hover::before {
            left: 100%;
        }

        .message-card:hover {
            transform: translateY(-4px) rotateX(2deg);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3), 0 0 0 1px rgba(255,255,255,0.1);
        }

        .form-card {
            transform-style: preserve-3d;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            perspective: 1000px;
            position: relative;
            overflow: hidden;
            margin-bottom: 2rem;
            z-index: 1;
        }

        .form-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2), 0 0 0 1px rgba(255,255,255,0.1);
        }

        .btn-send {
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px; /* Square shape with slight rounding */
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.5), 0 0 0 4px rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .btn-send:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 12px 30px rgba(139, 92, 246, 0.7), 0 0 0 6px rgba(255, 255, 255, 0.2);
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
        }

        .btn-send::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.6), transparent);
            transition: left 0.6s;
            z-index: -1;
        }

        .btn-send:hover::before {
            left: 100%;
        }

        .btn-send::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 20px;
            height: 200%;
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(25deg);
            transition: all 0.6s;
            z-index: -1;
        }

        .btn-send:hover::after {
            left: 120%;
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .pulse-dot {
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.7; }
        }

        .chat-history {
            max-height: 500px;
            overflow-y: auto;
            padding-right: 10px;
            position: relative;
            z-index: 1;
        }

        .delete-btn {
            background: linear-gradient(135deg, #EF4444, #DC2626);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
            display: flex;
            align-items: center;
            gap: 4px;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
            background: linear-gradient(135deg, #DC2626, #B91C1C);
        }

        .delete-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
            z-index: -1;
        }

        .delete-btn:hover::before {
            left: 100%;
        }

        .message-content {
            flex: 1;
            min-width: 0;
        }

        .message-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .message-body {
            margin-bottom: 12px;
            word-wrap: break-word;
        }

        .message-footer {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .recipient-info {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .admin-badge {
            font-size: 0.75rem;
            background: rgba(139, 92, 246, 0.2);
            color: #c4b5fd;
            padding: 2px 8px;
            border-radius: 9999px;
        }

        .message-actions {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            position: relative;
            z-index: 2;
        }

        /* Scrollbar styling */
        .chat-history::-webkit-scrollbar {
            width: 8px;
        }

        .chat-history::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
        }

        .chat-history::-webkit-scrollbar-thumb {
            background: rgba(139, 92, 246, 0.5);
            border-radius: 4px;
        }

        .chat-history::-webkit-scrollbar-thumb:hover {
            background: rgba(139, 92, 246, 0.7);
        }

        /* Enhanced Select Dropdown */
        .custom-select {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border: 1px solid rgba(139, 92, 246, 0.3);
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(139, 92, 246, 0.15);
        }

        .custom-select:hover {
            border-color: rgba(139, 92, 246, 0.5);
            box-shadow: 0 6px 25px rgba(139, 92, 246, 0.25);
        }

        .custom-select:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.3), 0 6px 25px rgba(139, 92, 246, 0.25);
        }

        .select-wrapper {
            position: relative;
            display: block;
        }

        .select-wrapper::after {
            content: "▼";
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
            pointer-events: none;
        }

        /* Option styling */
        option {
            background: #1e293b;
            color: #f1f5f9;
            padding: 0.5rem;
        }

        option:hover {
            background: #334155;
        }

        /* Custom scrollbar for select dropdown */
        select::-webkit-scrollbar {
            width: 8px;
        }

        select::-webkit-scrollbar-track {
            background: rgba(30, 41, 59, 0.5);
        }

        select::-webkit-scrollbar-thumb {
            background: #8b5cf6;
            border-radius: 4px;
        }

        select::-webkit-scrollbar-thumb:hover {
            background: #7c3aed;
        }

        /* Enhanced Custom Dropdown Button */
        .dropdown-button {
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
            border: 1px solid #7c3aed;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(139, 92, 246, 0.3);
            position: relative;
            z-index: 10;
            min-height: 56px;
            color: white;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1rem;
        }

        .dropdown-button:hover {
            border-color: #6366f1;
            box-shadow: 0 6px 25px rgba(139, 92, 246, 0.4);
            transform: translateY(-2px);
        }

        .dropdown-button:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.3), 0 6px 25px rgba(139, 92, 246, 0.25);
        }

        .dropdown-menu {
            background: #ffffff;
            border: 1px solid #d1d5db;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            max-height: 250px;
            overflow-y: auto;
            width: 100%;
            box-sizing: border-box;
            margin-top: 0.25rem;
        }

        .dark .dropdown-menu {
            background: #1f2937;
            border: 1px solid #4b5563;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .dropdown-item {
            transition: all 0.2s ease;
            position: relative;
            z-index: 1;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dark .dropdown-item {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background: linear-gradient(90deg, rgba(139, 92, 246, 0.1), transparent);
            transform: translateX(4px);
        }

        .dark .dropdown-item:hover {
            background: linear-gradient(90deg, rgba(139, 92, 246, 0.2), transparent);
        }

        /* Animation for dropdown items */
        .dropdown-item {
            animation: fadeInUp 0.3s ease-out forwards;
            opacity: 0;
            transform: translateY(10px);
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Staggered animation for dropdown items */
        .dropdown-item:nth-child(1) { animation-delay: 0.1s; }
        .dropdown-item:nth-child(2) { animation-delay: 0.15s; }
        .dropdown-item:nth-child(3) { animation-delay: 0.2s; }
        .dropdown-item:nth-child(4) { animation-delay: 0.25s; }
        .dropdown-item:nth-child(5) { animation-delay: 0.3s; }

        /* Conversation list styles */
        .conversation-list {
            max-height: 400px;
            overflow-y: auto;
            position: relative;
            z-index: 1;
        }

        .conversation-item {
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 3px solid transparent;
            position: relative;
            z-index: 1;
            padding: 0.75rem;
            margin-bottom: 0.75rem;
            border-radius: 0.5rem;
        }

        .conversation-item:hover {
            background: rgba(139, 92, 246, 0.1);
            border-left: 3px solid #8b5cf6;
        }

        .conversation-item.active {
            background: rgba(139, 92, 246, 0.2);
            border-left: 3px solid #8b5cf6;
        }

        .unread-indicator {
            width: 10px;
            height: 10px;
            background: #10B981;
            border-radius: 50%;
            display: inline-block;
        }

        /* Grid layout fixes */
        .messages-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem; /* Increased gap for better separation */
            position: relative;
            z-index: 1;
        }

        @media (min-width: 1024px) {
            .messages-container {
                grid-template-columns: 1fr 3fr;
                gap: 3rem; /* Increased gap on larger screens */
            }
        }

        /* Z-index fixes */
        .z-fix {
            position: relative;
            z-index: 1;
        }

        /* Fixed height for message area */
        .message-area {
            min-height: 500px;
            position: relative;
            z-index: 1;
        }

        /* Prevent overlapping */
        .no-overlap {
            position: relative;
            z-index: 1;
        }

        /* Enhanced spacing for better visual separation */
        .feature-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-section-title {
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(139, 92, 246, 0.3);
            margin-top: 1rem; /* Added to push the title down slightly */
        }

        .feature-spacing {
            margin-bottom: 2rem;
        }

        .element-spacing {
            margin-bottom: 1.5rem;
        }

        .recipient-label {
            margin-top: 0.5rem;
            margin-bottom: 1rem;
        }

        .btn-back {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(107, 114, 128, 0.4);
            position: relative;
            overflow: hidden;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(107, 114, 128, 0.5);
            background: linear-gradient(135deg, #4b5563, #374151);
        }

        .btn-back::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
            z-index: -1;
        }

        .btn-back:hover::before {
            left: 100%;
        }
    </style>
    @endpush

    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white">
        <div class="max-w-screen-xl mx-auto px-6 py-6">
            <!-- Enhanced Header -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-purple-600 via-purple-500 to-pink-500 p-8 text-white card-3d fade-in mb-8 z-fix">
                <div class="absolute inset-0 bg-black/20"></div>
                <div class="relative z-10 text-center">
                    <div class="flex items-center justify-center mb-4">
                        <div class="flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mr-4">
                            <i class="bx bxs-message-square text-3xl text-white floating"></i>
                        </div>
                        <div class="text-left">
                            <h1 class="text-4xl font-bold mb-2 gradient-text-outline">Message</h1>
                            <p class="text-xl text-purple-100 font-medium">Communication Center</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-center gap-4">
                        <div class="flex items-center gap-2 px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm">
                            <div class="w-3 h-3 bg-green-400 rounded-full pulse-dot"></div>
                            <span class="font-medium">Connected</span>
                        </div>
                        <div class="flex items-center gap-2 px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm">
                            <i class="bx bxs-group text-lg"></i>
                            <span class="font-medium">Team Chat</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Message -->
            @if (session('status'))
                <div class="mb-6 p-4 rounded-xl bg-green-500/20 border border-green-500/30 backdrop-blur-sm fade-in z-fix">
                    <div class="flex items-center gap-3">
                        <i class="bx bxs-check-circle text-green-400 text-xl"></i>
                        <span class="text-green-200 font-medium">{{ session('status') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-500/20 border border-red-500/30 backdrop-blur-sm fade-in z-fix">
                    <div class="flex items-center gap-3">
                        <i class="bx bxs-x-circle text-red-400 text-xl"></i>
                        <span class="text-red-200 font-medium">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <div class="messages-container">
                <!-- Conversation List (Desktop) -->
                <div class="hidden lg:block z-fix">
                    <div class="form-card card-3d bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 fade-in">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex items-center justify-center w-12 h-12 bg-purple-500/20 rounded-xl">
                                <i class="bx bxs-chat text-2xl text-purple-400"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-white">Conversations</h2>
                        </div>

                        <div class="conversation-list">
                            @foreach($users as $user)
                                @if($user->id !== auth()->id())
                                    <div class="conversation-item rounded-lg p-3 mb-2 {{ (isset($selectedUser) && $selectedUser->id === $user->id) ? 'active' : '' }}"
                                         onclick="window.location='{{ route('messages.conversation', $user->id) }}'">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center mr-3">
                                                    <span class="font-bold text-white">{{ substr($user->name, 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-white">{{ $user->name }}</div>
                                                    @if($user->hasRole('super_admin'))
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gradient-to-r from-purple-600 to-indigo-600 text-white">
                                                            Super Admin
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="z-fix">
                    <!-- Send Message Form -->
                    <div class="form-card card-3d bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 fade-in feature-section">
                        <div class="flex items-center gap-3 mb-6 feature-section-title">
                            <div class="flex items-center justify-center w-12 h-12 bg-purple-500/20 rounded-xl">
                                <i class="bx bxs-edit text-2xl text-purple-400"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-white">
                                @if(isset($selectedUser))
                                    Chat with {{ $selectedUser->name }}
                                @else
                                    Send Message
                                @endif
                            </h2>
                        </div>

                        <form method="POST" action="{{ route('messages.store') }}" class="grid gap-6">
                            @csrf
                            <div class="grid gap-4 element-spacing">
                                @if(!isset($selectedUser))
                                    <label class="text-sm font-medium text-white/80 flex items-center gap-2 recipient-label">
                                        <i class="bx bxs-user-plus text-purple-400"></i>
                                        Pilih Siapa yang Ingin Diajak Chat
                                    </label>

                                    <!-- Enhanced recipient selection with visual list -->
                                    <div class="recipient-option-grid grid gap-4 mt-2">
                                        @foreach(($users ?? []) as $u)
                                            @if($u->id !== auth()->id())
                                                <div class="recipient-option bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl p-4 cursor-pointer transition-all duration-300 hover:bg-purple-500/20 hover:border-purple-400/50 hover:transform hover:scale-[1.02]"
                                                     onclick="document.querySelector('input[name=to_user_id]').value='{{ $u->id }}'; document.querySelector('.selected-recipient-display').innerHTML='{{ $u->name }}'; document.querySelector('.recipient-selection-section').style.display='block'; document.querySelector('.recipient-option-grid').style.display='none';">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center mr-4">
                                                                <span class="font-bold text-white">{{ substr($u->name, 0, 1) }}</span>
                                                            </div>
                                                            <div>
                                                                <div class="font-medium text-white text-lg">{{ $u->name }}</div>
                                                                @if($u->hasRole('super_admin'))
                                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gradient-to-r from-purple-600 to-indigo-600 text-white mt-1">
                                                                        Super Admin
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <i class="bx bx-chevron-right text-purple-400 text-2xl"></i>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                    <!-- Hidden input to store selected user -->
                                    <input type="hidden" name="to_user_id" value="">

                                    <!-- Display for selected recipient -->
                                    <div class="recipient-selection-section" style="display: none;">
                                        <div class="flex items-center justify-between bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl p-4">
                                            <div class="flex items-center">
                                                <i class="bx bxs-user-check text-purple-400 text-xl mr-2"></i>
                                                <span class="text-white">Selected recipient: </span>
                                                <span class="selected-recipient-display font-medium text-white ml-2"></span>
                                            </div>
                                            <button type="button" class="text-purple-400 hover:text-purple-300"
                                                    onclick="document.querySelector('.recipient-selection-section').style.display='none'; document.querySelector('.recipient-option-grid').style.display='grid';">
                                                <i class="bx bx-x text-2xl"></i>
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <input type="hidden" name="to_user_id" value="{{ $selectedUser->id }}">
                                    <div class="flex items-center bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl p-4">
                                        <i class="bx bxs-user-check text-purple-400 text-xl mr-2"></i>
                                        <span class="text-white">Chatting with: </span>
                                        <span class="font-medium text-white ml-2">{{ $selectedUser->name }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="grid gap-4 element-spacing">
                                <label class="text-sm font-medium text-white/80">Message</label>
                                <textarea name="body" class="w-full bg-black/30 border border-white/20 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all resize-none" rows="4" placeholder="Type your message here..." required></textarea>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="btn-send">
                                    <i class="bx bxs-send text-lg"></i>
                                    Send Message
                                </button>
                            </div>
                        </form>

                        <!-- Back Button -->
                        <div class="mt-4">
                            <button type="button" class="btn-back" onclick="window.location.href='{{ route('messages') }}'">
                                <i class="bx bx-arrow-back text-lg"></i>
                                Back to Messages
                            </button>
                        </div>
                    </div>

                    <!-- Messages List -->
                    <div class="mt-8 feature-section">
                        <div class="flex items-center justify-between mb-6 feature-section-title">
                            <h2 class="text-2xl font-bold text-white">
                                @if(isset($selectedUser))
                                    Chat History with {{ $selectedUser->name }}
                                @else
                                    Recent Messages
                                @endif
                            </h2>
                            <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/20 border border-purple-500/40">
                                <div class="w-2 h-2 bg-purple-400 rounded-full pulse-dot"></div>
                                <span class="text-sm text-purple-300 font-medium">Live</span>
                            </div>
                        </div>

                        <div class="chat-history">
                            <div class="space-y-4">
                                @forelse(($messages ?? []) as $index => $m)
                                    <div class="message-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                                        <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                                            <div class="flex items-center justify-center w-12 h-12 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-xl flex-shrink-0">
                                                <i class="bx bxs-user text-2xl text-purple-400"></i>
                                            </div>
                                            <div class="message-content">
                                                <div class="message-header">
                                                    <span class="text-sm font-semibold text-white">{{ $m->fromUser->name }}</span>
                                                    @if($m->fromUser->hasRole('super_admin'))
                                                        <span class="admin-badge">Super Admin</span>
                                                    @endif
                                                    <i class="bx bxs-right-arrow-alt text-xs text-white/40 hidden sm:block"></i>
                                                    <span class="text-sm font-semibold text-purple-300">{{ $m->toUser->name }}</span>
                                                    @if($m->toUser->hasRole('super_admin'))
                                                        <span class="admin-badge">Super Admin</span>
                                                    @endif
                                                    <div class="w-2 h-2 bg-green-400 rounded-full pulse-dot"></div>
                                                </div>
                                                <div class="message-body text-sm text-white/80 leading-relaxed">
                                                    {{ $m->body }}
                                                </div>
                                                <div class="message-footer">
                                                    <i class="bx bxs-time text-xs text-white/50"></i>
                                                    <span class="text-xs text-white/50">{{ $m->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                            <div class="message-actions">
                                                @if(auth()->id() === $m->from_user_id || auth()->id() === $m->to_user_id)
                                                    <form method="POST" action="{{ route('messages.destroy', $m) }}" onsubmit="return confirm('Are you sure you want to delete this message? This action cannot be undone.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="delete-btn" title="Delete message">
                                                            <i class="bx bxs-trash text-sm"></i>
                                                            <span class="hidden sm:inline text-xs">Delete</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="message-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 fade-in text-center">
                                        <div class="flex items-center justify-center w-16 h-16 bg-gray-500/20 rounded-2xl mx-auto mb-4">
                                            <i class="bx bxs-message-square-dots text-3xl text-gray-400"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-white mb-2">No Messages Yet</h3>
                                        <p class="text-gray-400 text-sm">
                                            @if(isset($selectedUser))
                                                Start a conversation with {{ $selectedUser->name }} by sending a message above.
                                            @else
                                                Select a user to start a conversation or send your first message above.
                                            @endif
                                        </p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        window.AppUserId = {{ auth()->id() ?? 'null' }};
        function replyTo(userName) {
            const textarea = document.querySelector('textarea[name="body"]');
            if (textarea) {
                textarea.value = `@${userName} `;
                textarea.focus();
            }
        }

        // Realtime: append new incoming messages to the top
        window.addEventListener('realtime-message', (ev) => {
            const d = ev.detail;
            if (!d || !d.to_user || String(d.to_user.id) !== String(window.AppUserId)) return;
            const wrap = document.querySelector('.chat-history .space-y-4');
            if (!wrap) return;
            const node = document.createElement('div');
            node.className = 'message-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 fade-in';
            node.innerHTML = `
                <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                    <div class="flex items-center justify-center w-12 h-12 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-xl flex-shrink-0">
                        <i class="bx bxs-user text-2xl text-purple-400"></i>
                    </div>
                    <div class="message-content">
                        <div class="message-header">
                            <span class="text-sm font-semibold text-white">${d.from_user.name}</span>
                            <i class="bx bxs-right-arrow-alt text-xs text-white/40 hidden sm:block"></i>
                            <span class="text-sm font-semibold text-purple-300">${d.to_user.name}</span>
                            <div class="w-2 h-2 bg-green-400 rounded-full pulse-dot"></div>
                        </div>
                        <div class="message-body text-sm text-white/80 leading-relaxed">
                            ${d.body}
                        </div>
                        <div class="message-footer">
                            <i class="bx bxs-time text-xs text-white/50"></i>
                            <span class="text-xs text-white/50">Just now</span>
                        </div>
                    </div>
                </div>`;
            wrap.prepend(node);
            try {
                node.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } catch(_) {}
        });
    </script>
    @endpush
</x-layouts.app>
