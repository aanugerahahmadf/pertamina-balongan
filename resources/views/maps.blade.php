<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CCTV Monitoring - Interactive Maps</title>
        <style>@import "tailwindcss";</style>
        @vite('resources/js/app.js')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
        <style>
            .map-controls{position:absolute;top:12px;right:12px;z-index:1000;display:flex;gap:8px;align-items:center}
            .chip{padding:6px 10px;border-radius:9999px;font-weight:700;cursor:pointer;box-shadow:0 0 0 1px rgba(255,255,255,.15) inset, 0 8px 20px rgba(0,0,0,.25);transform:translateZ(0);transition:transform .2s ease, box-shadow .2s ease, opacity .2s ease}
            .chip:hover{transform:translateY(-2px)}
            .chip.active{box-shadow:0 0 0 2px #fff, 0 12px 28px rgba(0,0,0,.35)}
            .search{padding:10px 14px;border-radius:12px;background:rgba(0,0,0,.55);border:1px solid rgba(255,255,255,.2);color:#fff;backdrop-filter:blur(6px);box-shadow:0 8px 24px rgba(0,0,0,.35)}
            .leaflet-popup-content-wrapper{border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.45);border:1px solid rgba(255,255,255,.08);}
            .leaflet-popup-tip{display:none}
            .btn-live{padding:6px 10px;border-radius:10px;background:linear-gradient(135deg,#FF4433,#FF750F);color:#fff;font-weight:800;border:0;cursor:pointer;box-shadow:0 10px 22px rgba(255,68,51,.35);transition:transform .15s ease}
            .btn-live:hover{transform:translateY(-1px)}
        </style>
    </head>
    <body class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white font-sans">
        <!-- Enhanced Header -->
        <div class="relative z-50 bg-black/80 backdrop-blur-md border-b border-white/10">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <img src="/images/logo-pertamina.png" alt="Pertamina" class="h-8 w-auto filter drop-shadow-lg">
                        <div>
                            <h1 class="text-xl font-bold">CCTV Monitoring Maps</h1>
                            <p class="text-sm text-gray-300">PT KILANG PERTAMINA INTERNASIONAL - REFINERY UNIT VI BALONGAN</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="/dashboard" class="px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2">
                            <i class="bx bx-tachometer"></i> Dashboard
                        </a>
                        <div class="flex items-center gap-2 px-3 py-1 bg-green-600/20 border border-green-500/30 rounded-full">
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-xs font-medium">Live</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="h-dvh w-full relative">
            <!-- Enhanced Controls -->
            <div class="map-controls">
                <div class="search-container relative">
                    <i class="bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input id="search" class="search pl-10" placeholder="Cari gedung..." />
                </div>
                <div id="filter-online" class="chip active" style="background:linear-gradient(135deg, #065f46, #047857)">
                    <i class="bx bx-circle mr-1"></i> Online
                </div>
                <div id="filter-offline" class="chip active" style="background:linear-gradient(135deg, #7f1d1d, #991b1b)">
                    <i class="bx bx-circle mr-1"></i> Offline
                </div>
                <div id="filter-maint" class="chip active" style="background:linear-gradient(135deg, #78350f, #a16207)">
                    <i class="bx bx-circle mr-1"></i> Maintenance
                </div>
                <div class="chip" style="background:linear-gradient(135deg, #374151, #4b5563)" onclick="toggleAllFilters()">
                    <i class="bx bx-reset mr-1"></i> Reset
                </div>
            </div>

            <!-- Statistics Panel -->
            <div class="absolute top-4 left-4 z-50 bg-black/80 backdrop-blur-md rounded-xl p-4 border border-white/10">
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-400" id="online-count">0</div>
                        <div class="text-xs text-gray-300">Online</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-red-400" id="offline-count">0</div>
                        <div class="text-xs text-gray-300">Offline</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-yellow-400" id="maintenance-count">0</div>
                        <div class="text-xs text-gray-300">Maintenance</div>
                    </div>
                </div>
            </div>

            <div class="h-dvh w-full" id="map"></div>
        </div>
        <script>
            // Constrain map to RU VI Balongan bounding box
            const bounds = L.latLngBounds(
                L.latLng(-6.3785, 108.3200), // southwest approx
                L.latLng(-6.3620, 108.3385)  // northeast approx
            );
            const map = L.map('map', { maxBounds: bounds, maxBoundsViscosity: 0.9, minZoom: 14, maxZoom: 20 })
                .fitBounds(bounds);
            const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' });
            const sat = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3'], attribution: '© Google' });
            osm.addTo(map);
            L.control.layers({ 'OpenStreetMap': osm, 'Satellite': sat }).addTo(map);

            const statusToColor = { online: 'green', offline: 'red', maintenance: 'yellow' };
            let activeStatuses = new Set(['online','offline','maintenance']);

            const buildingMarkers = [];
            const roomMarkers = [];
            const cctvMarkers = [];

            function makeMarker(lat, lng, color, title){
                return L.circleMarker([lat, lng], { radius: 8, color: '#000', weight: 1, fillColor: color, fillOpacity: .9, title });
            }

            function addBuilding(b){
                if (b.latitude == null || b.longitude == null) return;
                const m = makeMarker(b.latitude, b.longitude, '#60a5fa', b.name).addTo(map);
                m.bindPopup(`<b>${b.name}</b>`);
                m.on('click', () => {
                    map.setView([b.latitude, b.longitude], 17);
                    addRooms(b.rooms||[]);
                    addCctvs(b.cctvs||[]);
                });
                buildingMarkers.push(m);
            }

            function addRooms(rooms){
                roomMarkers.forEach(m => map.removeLayer(m));
                roomMarkers.length = 0;
                rooms.forEach(r => {
                    if (r.latitude == null || r.longitude == null) return;
                    const m = makeMarker(r.latitude, r.longitude, '#34d399', r.name).addTo(map);
                    // Build CCTV list for this room with Live buttons
                    const list = (r.cctvs || [])
                        .map(c => `<div style='display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:6px;'>
                            <span style='font-size:12px'>${c.name || 'CCTV'}</span>
                            <button data-id="${c.id}" class="start-live btn-live">Live</button>
                        </div>`)
                        .join('');
                    const roomPopup = `<div style='min-width:220px'>
                        <b>${r.name}</b>
                        ${list || "<div style='margin-top:6px;font-size:12px;opacity:.8'>Tidak ada CCTV</div>"}
                    </div>`;
                    m.bindPopup(roomPopup);
                    m.on('click', () => map.setView([r.latitude, r.longitude], 18));
                    roomMarkers.push(m);
                });
            }

            function addCctvs(cctvs){
                cctvMarkers.forEach(m => map.removeLayer(m));
                cctvMarkers.length = 0;
                cctvs.forEach(c => {
                    if (!activeStatuses.has(c.status)) return;
                    if (c.latitude == null || c.longitude == null) return;
                    const color = statusToColor[c.status] || 'gray';
                    const m = makeMarker(c.latitude, c.longitude, color, c.name).addTo(map);
                    const btn = `<button data-id="${c.id}" class="start-live btn-live" style="margin-top:6px;">Live Stream</button>`;
                    m.bindPopup(`<div style='min-width:180px'><b>${c.name||'CCTV'}</b><br>Status: ${c.status}${btn}</div>`);
                    cctvMarkers.push(m);
                });
            }

            async function fetchData(){
                const res = await fetch('/map-data');
                const data = await res.json();
                (data.buildings||[]).forEach(addBuilding);
            }

            document.addEventListener('click', async (e) => {
                const btn = e.target.closest('.start-live');
                if (btn){
                    const id = btn.getAttribute('data-id');
                    const res = await fetch(`/stream/${id}/start`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }});
                    const json = await res.json();
                    if (json.hls){
                        const w = window.open('', '_blank');
                        w.document.write(`<video src='${json.hls}' controls autoplay style='width:100%;height:100dvh;background:#000'></video>`);
                    }
                }
            });

            function toggleChip(el, key){
                el.classList.toggle('active');
                if (el.classList.contains('active')) activeStatuses.add(key); else activeStatuses.delete(key);
                // refresh cctv markers by re-triggering last building click if any
                // or simply refetch
                fetch('/map-data').then(r=>r.json()).then(data=>{
                    cctvMarkers.forEach(m => map.removeLayer(m));
                    cctvMarkers.length = 0;
                    (data.buildings||[]).forEach(b=> addCctvs(b.cctvs||[]));
                });
            }

            document.getElementById('filter-online').addEventListener('click', (e)=> toggleChip(e.currentTarget, 'online'));
            document.getElementById('filter-offline').addEventListener('click', (e)=> toggleChip(e.currentTarget, 'offline'));
            document.getElementById('filter-maint').addEventListener('click', (e)=> toggleChip(e.currentTarget, 'maintenance'));
            // default all active
            document.getElementById('filter-online').classList.add('active');
            document.getElementById('filter-offline').classList.add('active');
            document.getElementById('filter-maint').classList.add('active');

            const search = document.getElementById('search');
            search.addEventListener('input', async () => {
                const q = search.value.toLowerCase();
                const res = await fetch('/map-data');
                const data = await res.json();
                const found = (data.buildings||[]).find(b => (b.name||'').toLowerCase().includes(q));
                if (found && found.latitude && found.longitude){
                    map.setView([found.latitude, found.longitude], 16);
                }
            });

            fetchData();

            // realtime updates via Echo bootstrap
            window.addEventListener('cctv-status', (ev) => {
                fetch('/map-data').then(r=>r.json()).then(data=>{
                    cctvMarkers.forEach(m => map.removeLayer(m));
                    cctvMarkers.length = 0;
                    (data.buildings||[]).forEach(b=> addCctvs(b.cctvs||[]));
                });
            });
            window.addEventListener('maps-data-changed', () => {
                // Refetch all layers when admin CRUD happens
                fetch('/map-data').then(r=>r.json()).then(data=>{
                    buildingMarkers.forEach(m => map.removeLayer(m));
                    roomMarkers.forEach(m => map.removeLayer(m));
                    cctvMarkers.forEach(m => map.removeLayer(m));
                    buildingMarkers.length = 0; roomMarkers.length = 0; cctvMarkers.length = 0;
                    (data.buildings||[]).forEach(addBuilding);
                });
            });
            // Enhanced statistics update
            function updateStatistics() {
                const onlineCount = document.getElementById('online-count');
                const offlineCount = document.getElementById('offline-count');
                const maintenanceCount = document.getElementById('maintenance-count');
                
                if (onlineCount && offlineCount && maintenanceCount) {
                    onlineCount.textContent = roomMarkers.filter(m => m.cctvs?.some(c => c.status === 'online')).length;
                    offlineCount.textContent = roomMarkers.filter(m => m.cctvs?.some(c => c.status === 'offline')).length;
                    maintenanceCount.textContent = roomMarkers.filter(m => m.cctvs?.some(c => c.status === 'maintenance')).length;
                }
            }

            // Enhanced toggle filters function
            function toggleAllFilters() {
                const filters = ['filter-online', 'filter-offline', 'filter-maint'];
                const allActive = filters.every(id => document.getElementById(id).classList.contains('active'));
                
                filters.forEach(id => {
                    const element = document.getElementById(id);
                    if (allActive) {
                        element.classList.remove('active');
                    } else {
                        element.classList.add('active');
                    }
                });
                
                updateActiveStatuses();
            }

            // Add search functionality
            document.getElementById('search').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                roomMarkers.forEach(marker => {
                    const markerText = marker.options.title?.toLowerCase() || '';
                    if (markerText.includes(searchTerm)) {
                        marker.addTo(map);
                    } else {
                        marker.remove();
                    }
                });
            });

            // Real-time updates
            setInterval(() => {
                updateStatistics();
            }, 5000);

            // Initialize statistics
            updateStatistics();
        </script>
    </body>
</html>
