<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 card-3d fade-in">
                <div class="text-xs text-neutral-500">Total Buildings</div>
                <div class="text-2xl font-bold">{{ \App\Models\Building::count() }}</div>
            </div>
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 card-3d fade-in">
                <div class="text-xs text-neutral-500">Total Rooms</div>
                <div class="text-2xl font-bold">{{ \App\Models\Room::count() }}</div>
            </div>
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 card-3d fade-in">
                <div class="text-xs text-neutral-500">CCTV Online</div>
                <div class="text-2xl font-bold text-emerald-500">{{ \App\Models\Cctv::where('status','online')->count() }}</div>
            </div>
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 card-3d fade-in">
                <div class="text-xs text-neutral-500">CCTV Offline</div>
                <div class="text-2xl font-bold text-rose-500">{{ \App\Models\Cctv::where('status','offline')->count() }}</div>
            </div>
        </div>

        <div class="flex gap-3 mt-2">
            <a href="{{ route('export.stats') }}" class="px-3 py-2 rounded-md btn-3d text-white text-xs">Export Stats</a>
            <a href="{{ route('export.buildings') }}" class="px-3 py-2 rounded-md glass text-white text-xs">Export Buildings</a>
            <a href="{{ route('export.rooms') }}" class="px-3 py-2 rounded-md glass text-white text-xs">Export Rooms</a>
            <a href="{{ route('export.cctvs') }}" class="px-3 py-2 rounded-md glass text-white text-xs">Export CCTVs</a>
            <a href="{{ route('export.users') }}" class="px-3 py-2 rounded-md glass text-white text-xs">Export Users</a>
            <a href="{{ route('export.contacts') }}" class="px-3 py-2 rounded-md glass text-white text-xs">Export Contacts</a>
        </div>

        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 mt-4 p-4 card-3d fade-in">
            <div class="text-sm text-neutral-500">Live Status (via Filament Admin for charts)</div>
            <div class="mt-2 text-xs text-neutral-400">Buka Admin Panel untuk melihat chart dan stats lebih lengkap.</div>
        </div>
    </div>
</x-layouts.app>
