<x-layouts.app :title="__('Contact')">
    @push('styles')
    <style>
        .contact-card {
            transform-style: preserve-3d;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            perspective: 1000px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .contact-card:hover::before {
            left: 100%;
        }
        
        .contact-card:hover {
            transform: translateY(-8px) rotateX(5deg) rotateY(5deg);
            box-shadow: 0 20px 40px rgba(255,68,51,0.3), 0 0 0 1px rgba(255,255,255,0.1), inset 0 1px 0 rgba(255,255,255,0.2);
        }
        
        .contact-icon {
            transition: all 0.3s ease;
        }
        
        .contact-card:hover .contact-icon {
            transform: scale(1.2) rotate(10deg);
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
    </style>
    @endpush
    
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white">
        <div class="max-w-6xl mx-auto p-6">
            <!-- Enhanced Header -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-red-600 via-red-500 to-orange-500 p-8 text-white card-3d fade-in mb-8">
                <div class="absolute inset-0 bg-black/20"></div>
                <div class="relative z-10 text-center">
                    <h1 class="text-4xl font-bold mb-2 gradient-text-outline floating">Contact Information</h1>
                    <p class="text-xl text-red-100 font-medium">PT KILANG PERTAMINA INTERNASIONAL - REFINERY UNIT VI BALONGAN</p>
                </div>
            </div>
            
            <!-- Contact Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Gmail Card -->
                <a href="mailto:aanugerahahmad27@gmail.com" class="contact-card group bg-gradient-to-br from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 backdrop-blur-sm border-2 border-red-400/50 hover:border-red-300 rounded-2xl p-6 text-center fade-in shadow-lg hover:shadow-red-500/25 transform hover:scale-105 transition-all duration-300 cursor-pointer">
                    <div class="flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4 mx-auto group-hover:bg-white/30 transition-colors group-hover:scale-110">
                        <i class="bx bxs-envelope contact-icon text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-white">Gmail</h3>
                    <p class="text-red-100 text-sm mb-3">aanugerahahmad27@gmail.com</p>
                    <div class="text-xs text-white/80 opacity-0 group-hover:opacity-100 transition-opacity">Click to send email</div>
                </a>
                
                <!-- Phone Card -->
                <a href="tel:+62" class="contact-card group bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 backdrop-blur-sm border-2 border-blue-400/50 hover:border-blue-300 rounded-2xl p-6 text-center fade-in shadow-lg hover:shadow-blue-500/25 transform hover:scale-105 transition-all duration-300 cursor-pointer">
                    <div class="flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4 mx-auto group-hover:bg-white/30 transition-colors group-hover:scale-110">
                        <i class="bx bxs-phone contact-icon text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-white">Phone</h3>
                    <p class="text-blue-100 text-sm mb-3">+62 XXX XXX XXXX</p>
                    <div class="text-xs text-white/80 opacity-0 group-hover:opacity-100 transition-opacity">Click to call</div>
                </a>
                
                <!-- Address Card -->
                <div class="contact-card group bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 backdrop-blur-sm border-2 border-green-400/50 hover:border-green-300 rounded-2xl p-6 text-center fade-in shadow-lg hover:shadow-green-500/25 transform hover:scale-105 transition-all duration-300 cursor-pointer">
                    <div class="flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4 mx-auto group-hover:bg-white/30 transition-colors group-hover:scale-110">
                        <i class="bx bxs-map contact-icon text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-white">Address</h3>
                    <p class="text-green-100 text-sm mb-3">Refinery Unit VI Balongan<br>Indramayu, Jawa Barat</p>
                    <div class="text-xs text-white/80 opacity-0 group-hover:opacity-100 transition-opacity">Location Information</div>
                </div>
                
                <!-- WhatsApp Card -->
                <a href="https://wa.me/" target="_blank" class="contact-card group bg-gradient-to-br from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 backdrop-blur-sm border-2 border-emerald-400/50 hover:border-emerald-300 rounded-2xl p-6 text-center fade-in shadow-lg hover:shadow-emerald-500/25 transform hover:scale-105 transition-all duration-300 cursor-pointer">
                    <div class="flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4 mx-auto group-hover:bg-white/30 transition-colors group-hover:scale-110">
                        <i class="bx bxl-whatsapp contact-icon text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-white">WhatsApp</h3>
                    <p class="text-emerald-100 text-sm mb-3">Chat with us</p>
                    <div class="text-xs text-white/80 opacity-0 group-hover:opacity-100 transition-opacity">Click to open WhatsApp</div>
                </a>
                
                <!-- Instagram Card -->
                <a href="https://instagram.com/" target="_blank" class="contact-card group bg-gradient-to-br from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 backdrop-blur-sm border-2 border-pink-400/50 hover:border-pink-300 rounded-2xl p-6 text-center fade-in shadow-lg hover:shadow-pink-500/25 transform hover:scale-105 transition-all duration-300 cursor-pointer">
                    <div class="flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4 mx-auto group-hover:bg-white/30 transition-colors group-hover:scale-110">
                        <i class="bx bxl-instagram contact-icon text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-white">Instagram</h3>
                    <p class="text-pink-100 text-sm mb-3">Follow us</p>
                    <div class="text-xs text-white/80 opacity-0 group-hover:opacity-100 transition-opacity">Click to open Instagram</div>
                </a>
                
                <!-- Emergency Card -->
                <div class="contact-card group bg-gradient-to-br from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 backdrop-blur-sm border-2 border-yellow-400/50 hover:border-yellow-300 rounded-2xl p-6 text-center fade-in shadow-lg hover:shadow-yellow-500/25 transform hover:scale-105 transition-all duration-300 cursor-pointer">
                    <div class="flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4 mx-auto group-hover:bg-white/30 transition-colors group-hover:scale-110">
                        <i class="bx bxs-shield-alt-2 contact-icon text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-white">Emergency</h3>
                    <p class="text-yellow-100 text-sm mb-3">24/7 Support</p>
                    <div class="text-xs text-white/80 opacity-0 group-hover:opacity-100 transition-opacity">Always Available</div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
