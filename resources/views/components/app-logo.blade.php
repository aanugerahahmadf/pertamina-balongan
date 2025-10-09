<div class="flex items-center justify-center w-full">
    <div class="bg-white rounded-lg p-2 flex items-center justify-center relative overflow-hidden border border-gray-200">
        <!-- Shiny column effect -->
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent opacity-40"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white via-transparent to-white opacity-60"></div>
        <div class="absolute top-0 left-1/4 right-1/4 h-1 bg-gradient-to-r from-transparent via-blue-300 to-transparent rounded-full"></div>
        <div class="absolute bottom-0 left-1/4 right-1/4 h-1 bg-gradient-to-r from-transparent via-blue-300 to-transparent rounded-full"></div>

        <!-- Shine effect -->
        <div class="absolute top-1/2 left-0 w-full h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent animate-pulse"></div>

        <img src="/images/logo-pertamina.png" alt="Pertamina" style="width: 140px; height: 110px;" />
    </div>
</div>

<style>
@keyframes pulse {
    0% { opacity: 0.3; }
    50% { opacity: 0.6; }
    100% { opacity: 0.3; }
}
.animate-pulse {
    animation: pulse 2s infinite;
}
</style>
