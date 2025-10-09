<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex items-center justify-between p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
            <div>
                <h2 class="text-3xl font-bold">Live Stream CCTV</h2>
                <p class="text-gray-600 dark:text-gray-400 text-xl">
                    Real-time monitoring system
                </p>
            </div>
            <div>
                <span class="inline-flex items-center px-4 py-2 rounded-full text-xl font-medium bg-red-100 text-red-800">
                    <div class="w-3 h-3 bg-red-600 rounded-full animate-pulse mr-3"></div>
                    LIVE
                </span>
            </div>
        </div>

        <!-- Camera Selection -->
        <div class="bg-white rounded-lg shadow-sm dark:bg-gray-800 p-6">
            <h3 class="text-2xl font-bold mb-6">Select Camera</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach(\App\Models\Cctv::all() as $cctv)
                    <div class="border-2 rounded-xl p-6 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700 cursor-pointer transition-all duration-200 {{ $this->selectedCctv && $this->selectedCctv->id === $cctv->id ? 'ring-4 ring-primary-500 border-primary-500' : '' }}"
                         wire:click="selectCctv({{ $cctv->id }})">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-xl font-bold">{{ $cctv->name }}</h4>
                                <p class="text-lg text-gray-600 dark:text-gray-400">{{ $cctv->building->name ?? 'N/A' }} - {{ $cctv->room->name ?? 'N/A' }}</p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-lg font-medium
                                {{ $cctv->status === 'online' ? 'bg-green-100 text-green-800' :
                                   ($cctv->status === 'offline' ? 'bg-red-100 text-red-800' :
                                   'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst($cctv->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Main Live Stream Display - LARGE "Layar Kotak" with minimum height -->
        <div class="bg-gray-900 rounded-2xl overflow-hidden border-8 border-red-600 shadow-2xl min-h-[800px]">
            <div class="relative bg-black w-full h-full">
                <!-- Header bar with LIVE indicator -->
                <div class="absolute top-0 left-0 right-0 z-10 bg-red-600 bg-opacity-95 p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-5 h-5 bg-white rounded-full animate-pulse"></div>
                            <span class="text-white font-bold text-3xl">LIVE STREAM</span>
                        </div>
                        <div class="text-white text-2xl font-semibold">
                            @if($this->selectedCctv)
                                {{ $this->selectedCctv->name }} - {{ $this->selectedCctv->building->name ?? 'N/A' }}
                            @else
                                CCTV Monitoring System
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Video Player Area -->
                @if($this->selectedCctv)
                    @if($this->hlsUrl)
                        <div class="flex items-center justify-center w-full pt-20 min-h-[800px]">
                            <video id="live-stream-player" class="w-full h-full max-h-[700px] object-contain" controls autoplay playsinline>
                                <source src="{{ $this->hlsUrl }}" type="application/x-mpegURL">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    @else
                        <!-- No stream display - LARGE SIZE -->
                        <div class="flex items-center justify-center w-full pt-20 min-h-[800px]">
                            <div class="text-center text-white">
                                <div class="mx-auto w-48 h-48 bg-red-600 rounded-full flex items-center justify-center mb-10">
                                    <i class="bx bx-video-off text-6xl"></i>
                                </div>
                                <h3 class="text-4xl font-bold text-red-500 mb-6">STREAM NOT STARTED</h3>
                                <p class="text-gray-400 text-2xl mb-8">Click "Start Stream" to begin viewing the live feed</p>
                                <x-filament::button wire:click="startStream" color="success" size="xl" class="text-2xl px-10 py-5">
                                    Start Stream
                                </x-filament::button>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="flex items-center justify-center w-full pt-20 min-h-[800px]">
                        <div class="text-center text-white">
                            <div class="mx-auto w-48 h-48 bg-red-600 rounded-full flex items-center justify-center mb-10">
                                <i class="bx bx-video-off text-6xl"></i>
                            </div>
                            <h3 class="text-4xl font-bold text-red-500 mb-6">SELECT A CAMERA TO VIEW</h3>
                            <p class="text-gray-400 text-2xl mb-8">Please select a CCTV camera from the list above to start viewing the live stream</p>
                        </div>
                    </div>
                @endif

                <!-- Footer with time info -->
                <div class="absolute bottom-0 left-0 right-0 z-10 bg-black bg-opacity-90 p-6">
                    <div class="flex justify-between text-white text-2xl">
                        <span>CCTV Monitoring System</span>
                        <span id="current-time">{{ now()->format('H:i:s') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recordings & Screenshots Section -->
        @if(count($this->recordings) > 0)
        <div class="bg-white rounded-lg shadow-sm dark:bg-gray-800 p-6">
            <h3 class="text-2xl font-bold mb-6">Recordings & Screenshots</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($this->recordings as $recording)
                    <div class="border-2 rounded-lg p-6 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-lg font-medium
                                {{ $recording['type'] === 'screenshot' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ ucfirst($recording['type']) }}
                            </span>
                            <span class="text-lg text-gray-500">{{ $recording['timestamp']->format('H:i:s') }}</span>
                        </div>
                        @if($recording['type'] === 'screenshot')
                            <img src="{{ $recording['url'] }}" alt="Screenshot" class="w-full h-48 object-cover rounded mb-4">
                        @else
                            <div class="w-full h-48 bg-gray-200 rounded mb-4 flex items-center justify-center">
                                <i class="bx bx-video text-5xl text-gray-600"></i>
                            </div>
                        @endif
                        <p class="text-xl font-medium mb-2">{{ $recording['title'] }}</p>
                        <a href="{{ $recording['url'] }}" target="_blank" class="text-primary-600 hover:underline text-lg">
                            View {{ $recording['type'] }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Instructions Section -->
        <div class="p-8 bg-white rounded-lg shadow-sm dark:bg-gray-800">
            <h3 class="text-2xl font-bold mb-6">How to Use Live Stream</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="border-2 rounded-xl p-6 dark:border-gray-700">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 dark:bg-blue-900">
                        <span class="text-blue-600 font-bold text-2xl dark:text-blue-300">1</span>
                    </div>
                    <h4 class="text-xl font-bold mb-4">Select Camera</h4>
                    <p class="text-lg text-gray-600 dark:text-gray-400">
                        Choose a CCTV camera from the list above to view its live stream.
                    </p>
                </div>
                <div class="border-2 rounded-xl p-6 dark:border-gray-700">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 dark:bg-blue-900">
                        <span class="text-blue-600 font-bold text-2xl dark:text-blue-300">2</span>
                    </div>
                    <h4 class="text-xl font-bold mb-4">Start Stream</h4>
                    <p class="text-lg text-gray-600 dark:text-gray-400">
                        Click the "Start Stream" button to begin streaming the selected camera.
                    </p>
                </div>
                <div class="border-2 rounded-xl p-6 dark:border-gray-700">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 dark:bg-blue-900">
                        <span class="text-blue-600 font-bold text-2xl dark:text-blue-300">3</span>
                    </div>
                    <h4 class="text-xl font-bold mb-4">Record & Screenshot</h4>
                    <p class="text-lg text-gray-600 dark:text-gray-400">
                        Use the controls to take screenshots or record videos while streaming.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Add JavaScript for player error handling and time updates -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const player = document.getElementById("live-stream-player");
        if (player) {
            player.addEventListener("error", function(e) {
                console.log("Video player error:", e);
            });
        }

        // Update time every second
        setInterval(function() {
            const timeElement = document.getElementById("current-time");
            if (timeElement) {
                const now = new Date();
                timeElement.textContent = now.getHours().toString().padStart(2, "0") + ":" + now.getMinutes().toString().padStart(2, "0") + ":" + now.getSeconds().toString().padStart(2, "0");
            }
        }, 1000);
    });
    </script>
</x-filament-panels::page>
