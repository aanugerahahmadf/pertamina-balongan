<x-layouts.app :title="__('Messages')">
    @push('styles')
    <style>
        .message-card {
            transform-style: preserve-3d;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            perspective: 1000px;
            position: relative;
            overflow: hidden;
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
        }
        
        .form-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2), 0 0 0 1px rgba(255,255,255,0.1);
        }
        
        .btn-send {
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }
        
        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
            background: linear-gradient(135deg, #059669, #047857);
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
    </style>
    @endpush
    
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white">
        <div class="max-w-screen-xl mx-auto px-6 py-6">
            <!-- Enhanced Header -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-purple-600 via-purple-500 to-pink-500 p-8 text-white card-3d fade-in mb-8">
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
                <div class="mb-6 p-4 rounded-xl bg-green-500/20 border border-green-500/30 backdrop-blur-sm fade-in">
                    <div class="flex items-center gap-3">
                        <i class="bx bxs-check-circle text-green-400 text-xl"></i>
                        <span class="text-green-200 font-medium">{{ session('status') }}</span>
                    </div>
                </div>
            @endif
            
            <!-- Send Message Form -->
            <div class="form-card card-3d bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 fade-in mb-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="flex items-center justify-center w-12 h-12 bg-purple-500/20 rounded-xl">
                        <i class="bx bxs-edit text-2xl text-purple-400"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Send Message</h2>
                </div>
                
                <form method="POST" action="{{ route('messages.store') }}" class="grid gap-4">
                    @csrf
                    <div class="grid gap-2">
                        <label class="text-sm font-medium text-white/80">Send to</label>
                        <select name="to_user_id" class="w-full bg-black/30 border border-white/20 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                            @foreach(($users ?? []) as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-2">
                        <label class="text-sm font-medium text-white/80">Message</label>
                        <textarea name="body" class="w-full bg-black/30 border border-white/20 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all resize-none" rows="4" placeholder="Type your message here..."></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="flex items-center gap-2 px-6 py-3 rounded-lg bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-medium shadow-lg hover:shadow-purple-500/25 transform hover:scale-105 transition-all duration-300 cursor-pointer border border-purple-400/50">
                            <i class="bx bxs-send text-lg"></i>
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Messages List -->
            <div class="space-y-4">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-white">Recent Messages</h2>
                    <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/20 border border-purple-500/40">
                        <div class="w-2 h-2 bg-purple-400 rounded-full pulse-dot"></div>
                        <span class="text-sm text-purple-300 font-medium">Live</span>
                    </div>
                </div>
                
                <div class="grid gap-4" x-data>
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                <div class="grid gap-4">
                    @forelse(($messages ?? []) as $index => $m)
                        <div class="message-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                            <div class="flex items-start gap-4">
                                <div class="flex items-center justify-center w-12 h-12 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-xl">
                                    <i class="bx bxs-user text-2xl text-purple-400"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="text-sm font-semibold text-white">{{ $m->fromUser->name }}</span>
                                        <i class="bx bxs-right-arrow-alt text-xs text-white/40"></i>
                                        <span class="text-sm font-semibold text-purple-300">{{ $m->toUser->name }}</span>
                                        <div class="w-2 h-2 bg-green-400 rounded-full pulse-dot"></div>
                                    </div>
                                    <div class="text-sm text-white/80 mb-3 leading-relaxed">{{ $m->body }}</div>
                                    <div class="flex items-center gap-2">
                                        <i class="bx bxs-time text-xs text-white/50"></i>
                                        <span class="text-xs text-white/50">{{ $m->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button class="p-2 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white shadow-lg hover:shadow-blue-500/25 transform hover:scale-105 transition-all duration-300 cursor-pointer border border-blue-400/50" onclick="replyTo('{{ $m->fromUser->name }}')">
                                        <i class="bx bxs-reply text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="message-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 fade-in text-center">
                            <div class="flex items-center justify-center w-16 h-16 bg-gray-500/20 rounded-2xl mx-auto mb-4">
                                <i class="bx bxs-message-square-dots text-3xl text-gray-400"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-white mb-2">No Messages Yet</h3>
                            <p class="text-gray-400 text-sm">Start a conversation by sending your first message above.</p>
                        </div>
                    @endforelse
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
            const wrap = document.querySelector('.space-y-4 .grid');
            if (!wrap) return;
            const node = document.createElement('div');
            node.className = 'message-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 fade-in';
            node.innerHTML = `
                <div class="flex items-start gap-4">
                    <div class="flex items-center justify-center w-12 h-12 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-xl">
                        <i class="bx bxs-user text-2xl text-purple-400"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-sm font-semibold text-white">${d.from_user.name}</span>
                            <i class="bx bxs-right-arrow-alt text-xs text-white/40"></i>
                            <span class="text-sm font-semibold text-purple-300">${d.to_user.name}</span>
                            <div class="w-2 h-2 bg-green-400 rounded-full pulse-dot"></div>
                        </div>
                        <div class="text-sm text-white/80 mb-3 leading-relaxed">${d.body}</div>
                        <div class="flex items-center gap-2">
                            <i class="bx bxs-time text-xs text-white/50"></i>
                            <span class="text-xs text-white/50">Just now</span>
                        </div>
                    </div>
                </div>`;
            wrap.prepend(node);
            try { node.scrollIntoView({ behavior: 'smooth', block: 'start' }); } catch(_) {}
        });
    </script>
    @endpush
    </div>
</x-layouts.app>
