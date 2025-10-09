<x-layouts.app :title="__('Maps')">
    @vite('resources/js/app.js')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    @push('styles')
    <style>
        #map { height: 100%; width: 100%; }
        .map-controls {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 1000;
            display: flex;
            gap: 8px;
            align-items: center;
        }

        /* Adjust controls position to account for sidebar on large screens */
        @media (min-width: 1024px) {
            .map-controls {
                right: 12px; /* Keep controls within the main content area */
            }
        }

        .chip {
            padding: 6px 10px;
            border-radius: 9999px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 0 0 1px rgba(255,255,255,.15) inset, 0 8px 20px rgba(0,0,0,.25);
            transform: translateZ(0);
            transition: transform .2s ease, box-shadow .2s ease, opacity .2s ease;
        }
        .chip:hover {
            transform: translateY(-2px);
        }
        .chip.active {
            box-shadow: 0 0 0 2px #fff, 0 12px 28px rgba(0,0,0,.35);
        }
        .search {
            padding: 10px 14px;
            border-radius: 12px;
            background: rgba(0,0,0,.55);
            border: 1px solid rgba(255,255,255,.2);
            color: #fff;
            backdrop-filter: blur(6px);
            box-shadow: 0 8px 24px rgba(0,0,0,.35);
        }
        .leaflet-popup-content-wrapper {
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,.45);
            border: 1px solid rgba(255,255,255,.08);
        }
        .leaflet-popup-tip {
            display: none;
        }
        .btn-live {
            padding: 6px 10px;
            border-radius: 10px;
            background: linear-gradient(135deg,#FF4433,#FF750F);
            color: #fff;
            font-weight: 800;
            border: 0;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(255,68,51,.35);
            transition: transform .15s ease;
        }
        .btn-live:hover {
            transform: translateY(-1px);
        }
        /* Autocomplete suggestions */
        .suggestions {
            position: absolute;
            top: 44px;
            left: 0;
            min-width: 260px;
            background: rgba(0,0,0,.75);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 12px;
            backdrop-filter: blur(6px);
            box-shadow: 0 16px 40px rgba(0,0,0,.45);
            overflow: hidden;
            z-index: 1001; /* Ensure suggestions appear above map */
        }
        .suggestion-item {
            padding: 10px 12px;
            display: flex;
            gap: 8px;
            align-items: center;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: transform .12s ease, background .12s ease, box-shadow .12s ease;
        }
        .suggestion-item:hover {
            background: rgba(255,255,255,.06);
            transform: translateY(-1px);
        }
        .card-3d {
            border-radius: 1rem;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        /* Ensure statistics panel doesn't overlap sidebar */
        .statistics-panel {
            position: absolute;
            top: 80px; /* Move below search box and layer control */
            left: 1rem;
            z-index: 999;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            padding: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-width: calc(100% - 2rem); /* Prevent overflow */
        }

        /* Adjust for large screens with sidebar */
        @media (min-width: 1024px) {
            .statistics-panel {
                left: calc(1rem + 16rem); /* Account for sidebar width */
                max-width: calc(100% - 2rem - 16rem); /* Adjust for sidebar */
            }
        }

        /* Layer control styling */
        .leaflet-control-layers {
            background: rgba(0, 0, 0, 0.8) !important;
            backdrop-filter: blur(10px);
            border-radius: 8px !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
            color: white !important;
            margin-top: 70px !important; /* Move below search box */
            margin-right: 10px !important;
            z-index: 1000 !important;
            min-width: 180px !important;
        }
        .leaflet-control-layers-expanded {
            padding: 10px !important;
        }
        .leaflet-control-layers-selector {
            margin-right: 8px !important;
        }
        .leaflet-control-layers label {
            color: white !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            display: block !important;
            margin-bottom: 5px !important;
        }
        .leaflet-control-layers-overlays {
            margin-top: 8px !important;
        }
    </style>
    @endpush

    <div class="min-h-screen">
        <!-- Enhanced Header Title -->
        <div class="max-w-screen-xl mx-auto px-6 pt-6">
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Maps</h1>
        </div>

        <div class="h-[calc(100vh-200px)] max-w-screen-xl mx-auto w-full relative mt-4 rounded-xl overflow-hidden">
            <!-- Toast Notification -->
            <div id="map-toast" class="hidden absolute top-4 right-4 z-[1001] px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-sm shadow-xl backdrop-blur-md">
                <i class="bx bx-sync animate-spin mr-2"></i>
                <span>Data diperbarui</span>
            </div>

            <!-- Enhanced Compact Search Box - Top Right Position -->
            <div class="map-controls absolute top-4 right-4 z-[1000]">
                <div class="relative">
                    <!-- Compact rectangular search container -->
                    <div class="bg-black/80 backdrop-blur-lg rounded-lg border border-white/20 shadow-xl overflow-hidden w-64">
                        <div class="flex items-center">
                            <!-- Search input - compact size -->
                            <input
                                id="search"
                                class="w-full py-2 px-3 bg-transparent text-white placeholder-gray-400 focus:outline-none focus:ring-0 text-sm"
                                placeholder="Cari gedung..."
                                autocomplete="off"
                            />

                            <!-- Decorative pulse indicator -->
                            <div class="pr-3">
                                <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Search suggestions -->
                    <div id="search-suggest" class="suggestions hidden absolute top-full mt-1 w-full rounded-lg overflow-hidden shadow-xl z-[1001]"></div>
                </div>
            </div>

            <!-- Enhanced Compact Statistics Panel - Top Left Position -->
            <div class="statistics-panel absolute top-20 left-4 z-[999]">
                <div class="flex gap-2">
                    <!-- Online Status Box -->
                    <div class="relative bg-gradient-to-br from-green-900/90 to-green-700/90 backdrop-blur-lg rounded-lg p-2 border border-green-500/40 shadow-xl overflow-hidden w-24">
                        <!-- Shiny Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent transform -skew-x-12 animate-shine"></div>

                        <!-- Content -->
                        <div class="relative flex items-center justify-between">
                            <i class="bx bxs-video text-green-300 text-sm"></i>
                            <div class="text-right">
                                <div class="text-[10px] text-green-200 font-semibold">ONLINE</div>
                                <div class="text-base font-bold text-white" id="online-count">0</div>
                            </div>
                        </div>

                        <!-- Decorative Elements -->
                        <div class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-green-500/30"></div>
                        <div class="absolute -bottom-1 -left-1 w-3 h-3 rounded-full bg-green-400/20"></div>
                    </div>

                    <!-- Offline Status Box -->
                    <div class="relative bg-gradient-to-br from-red-900/90 to-red-700/90 backdrop-blur-lg rounded-lg p-2 border border-red-500/40 shadow-xl overflow-hidden w-24">
                        <!-- Shiny Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent transform -skew-x-12 animate-shine"></div>

                        <!-- Content -->
                        <div class="relative flex items-center justify-between">
                            <i class="bx bxs-error-circle text-red-300 text-sm"></i>
                            <div class="text-right">
                                <div class="text-[10px] text-red-200 font-semibold">OFFLINE</div>
                                <div class="text-base font-bold text-white" id="offline-count">0</div>
                            </div>
                        </div>

                        <!-- Decorative Elements -->
                        <div class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-red-500/30"></div>
                        <div class="absolute -bottom-1 -left-1 w-3 h-3 rounded-full bg-red-400/20"></div>
                    </div>

                    <!-- Maintenance Status Box -->
                    <div class="relative bg-gradient-to-br from-yellow-900/90 to-yellow-700/90 backdrop-blur-lg rounded-lg p-2 border border-yellow-500/40 shadow-xl overflow-hidden w-24">
                        <!-- Shiny Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent transform -skew-x-12 animate-shine"></div>

                        <!-- Content -->
                        <div class="relative flex items-center justify-between">
                            <i class="bx bxs-wrench text-yellow-300 text-sm"></i>
                            <div class="text-right">
                                <div class="text-[10px] text-yellow-200 font-semibold">MAINT</div>
                                <div class="text-base font-bold text-white" id="maintenance-count">0</div>
                            </div>
                        </div>

                        <!-- Decorative Elements -->
                        <div class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-yellow-500/30"></div>
                        <div class="absolute -bottom-1 -left-1 w-3 h-3 rounded-full bg-yellow-400/20"></div>
                    </div>
                </div>
            </div>

            <div id="map" class="h-full w-full rounded-xl"></div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Constrain map to RU VI Balongan bounding box
        const bounds = L.latLngBounds(
            L.latLng(-6.3785, 108.3200), // southwest approx
            L.latLng(-6.3620, 108.3385)  // northeast approx
        );
        const map = L.map('map', { maxBounds: bounds, maxBoundsViscosity: 0.9, minZoom: 14, maxZoom: 20 })
            .fitBounds(bounds);

        // Create tile layers with proper attribution
        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 20
        });

        const sat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles © <a href="https://www.esri.com/">Esri</a> & contributors',
            maxZoom: 20
        });

        // Add both layers to the map
        osm.addTo(map);

        // Create layer control and add to map
        const baseLayers = {
            "OpenStreetMap": osm,
            "Satellite": sat
        };

        // Add layer control to the map with proper positioning
        const layerControl = L.control.layers(baseLayers, {}, {
            position: 'topright',
            collapsed: false
        }).addTo(map);

        // Ensure the layer control is visible by bringing it to front
        layerControl.getContainer().style.zIndex = "1000";

        const statusToColor = { online: 'green', offline: 'red', maintenance: 'yellow' };
        let activeStatuses = new Set(['online','offline','maintenance']);

        const buildingMarkers = [];
        const roomMarkers = [];
        const cctvMarkers = [];
        let BUILDINGS = [];

        function makePoint(lat, lng, color, title){
            return L.circleMarker([lat, lng], { radius: 8, color: '#000', weight: 1, fillColor: color, fillOpacity: .9, title });
        }
        function makeIcon(lat, lng, url, title){
            try {
                const icon = L.icon({
                    iconUrl: url,
                    iconSize: [28, 28],
                    iconAnchor: [14, 28],
                    popupAnchor: [0, -24]
                });
                return L.marker([lat, lng], { icon, title });
            } catch (_) {
                return makePoint(lat, lng, '#60a5fa', title);
            }
        }
        // Default icons (building: map pin; room: round CCTV)
        const buildingDefaultIconUrl = 'https://cdn.jsdelivr.net/gh/pointhi/leaflet-color-markers@master/img/marker-icon-blue.png';
        const roomDefaultIconUrl = 'https://cdn.jsdelivr.net/gh/atisawd/boxicons/svg/solid/bxs-cctv.svg';
        function resolveIconUrl(entity, fallback){
            return entity?.marker_icon || entity?.marker_icon_path || entity?.icon_url || entity?.icon || fallback || null;
        }

        function addBuilding(b){
            if (b.latitude == null || b.longitude == null) return;
            const bIcon = resolveIconUrl(b, buildingDefaultIconUrl);
            const m = (bIcon ? makeIcon(b.latitude, b.longitude, bIcon, b.name) : makePoint(b.latitude, b.longitude, '#60a5fa', b.name)).addTo(map);
            m.bindPopup(`<div style='min-width:200px'>
                <b>${b.name}</b>
                <div style='margin-top:8px;display:flex;gap:6px'>
                    <a href="/locations?building=${encodeURIComponent(b.id)}" class="btn-live" style="text-decoration:none;display:inline-block;padding:6px 10px;">CCTV</a>
                </div>
            </div>`);
            m.on('click', () => {
                map.setView([b.latitude, b.longitude], 17);
                addRooms(b.rooms||[]);
                // Prefer plotting CCTV markers aggregated from this building's rooms
                const aggregated = (b.rooms||[]).flatMap(r => (r.cctvs||[]));
                addCctvs(aggregated.length ? aggregated : (b.cctvs||[]));
            });
            buildingMarkers.push(m);
        }

        function addRooms(rooms){
            roomMarkers.forEach(m => map.removeLayer(m));
            roomMarkers.length = 0;
            rooms.forEach(r => {
                if (r.latitude == null || r.longitude == null) return;
                const rIcon = resolveIconUrl(r, roomDefaultIconUrl);
                const m = (rIcon ? makeIcon(r.latitude, r.longitude, rIcon, r.name) : makePoint(r.latitude, r.longitude, '#34d399', r.name)).addTo(map);
                // Build CCTV list for this room with Live buttons
                const list = (r.cctvs || [])
                    .map(c => `<div style='display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:6px;'>
                        <span style='font-size:12px'>${c.name || 'CCTV'}</span>
                        <button data-id="${c.id}" class="start-live btn-live">Live</button>
                    </div>`)
                    .join('');
                const roomPopup = `<div style='min-width:220px'>
                    <b>${r.name}</b>
                    <div style='margin-top:6px'>
                        <a href="/locations?building=${encodeURIComponent(r.building_id)}&room=${encodeURIComponent(r.id)}" class="btn-live" style="text-decoration:none;display:inline-block;padding:6px 10px;background:linear-gradient(135deg,#3B82F6,#2563EB)">Buka CCTV</a>
                    </div>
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
                const m = makePoint(c.latitude, c.longitude, color, c.name).addTo(map);
                m.options._status = c.status;
                const btn = `<button data-id="${c.id}" class="start-live btn-live" style="margin-top:6px;">Live Stream</button>`;
                m.bindPopup(`<div style='min-width:180px'><b>${c.name||'CCTV'}</b><br>Status: ${c.status}${btn}</div>`);
                cctvMarkers.push(m);
            });
        }

        async function fetchData(){
            const res = await fetch('/map-data');
            const data = await res.json();
            BUILDINGS = data.buildings||[];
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
        const suggestBox = document.getElementById('search-suggest');
        search.addEventListener('input', async () => {
            const q = search.value.toLowerCase();
            // suggestions
            if (!q){ suggestBox.classList.add('hidden'); suggestBox.innerHTML=''; return; }
            const matches = (BUILDINGS||[]).filter(b => (b.name||'').toLowerCase().includes(q)).slice(0,8);
            if (!matches.length){ suggestBox.classList.add('hidden'); suggestBox.innerHTML=''; return; }
            suggestBox.innerHTML = matches.map(b => `
                <div class="suggestion-item" data-zoom="${b.id}">
                    <i class="bx bxs-building-house text-blue-400"></i>
                    <span>${b.name}</span>
                </div>
            `).join('');
            suggestBox.classList.remove('hidden');
        });
        document.addEventListener('click', (e)=>{
            const item = e.target.closest('[data-zoom]');
            if (item){
                const id = parseInt(item.getAttribute('data-zoom'));
                const b = (BUILDINGS||[]).find(x=>x.id===id);
                if (b && b.latitude && b.longitude){
                    map.setView([b.latitude, b.longitude], 16);
                    addRooms(b.rooms||[]);
                    const aggregated = (b.rooms||[]).flatMap(r => (r.cctvs||[]));
                    addCctvs(aggregated.length ? aggregated : (b.cctvs||[]));
                }
                suggestBox.classList.add('hidden');
                suggestBox.innerHTML='';
            } else if (!e.target.closest('.search-container')) {
                suggestBox.classList.add('hidden');
            }
        });

        fetchData();

        // realtime updates via Echo bootstrap
        window.addEventListener('cctv-status', (ev) => {
            fetch('/map-data').then(r=>r.json()).then(data=>{
                BUILDINGS = data.buildings||[];
                cctvMarkers.forEach(m => map.removeLayer(m));
                cctvMarkers.length = 0;
                (data.buildings||[]).forEach(b=> addCctvs(b.cctvs||[]));
            });
        });
        function showToast() {
            const t = document.getElementById('map-toast');
            if (!t) return;
            t.classList.remove('hidden');
            clearTimeout(window.__map_toast__);
            window.__map_toast__ = setTimeout(()=> t.classList.add('hidden'), 2000);
        }

        window.addEventListener('maps-data-changed', () => {
            // Refetch all layers when admin CRUD happens
            fetch('/map-data').then(r=>r.json()).then(data=>{
                buildingMarkers.forEach(m => map.removeLayer(m));
                roomMarkers.forEach(m => map.removeLayer(m));
                cctvMarkers.forEach(m => map.removeLayer(m));
                buildingMarkers.length = 0; roomMarkers.length = 0; cctvMarkers.length = 0;
                BUILDINGS = data.buildings||[];
                (data.buildings||[]).forEach(addBuilding);
                showToast();
            });
        });
        // Enhanced statistics update
        function updateStatistics() {
            const onlineCount = document.getElementById('online-count');
            const offlineCount = document.getElementById('offline-count');
            const maintenanceCount = document.getElementById('maintenance-count');

            let on = 0, off = 0, maint = 0;
            cctvMarkers.forEach(m => {
                const st = m.options._status;
                if (st === 'online') on++;
                else if (st === 'offline') off++;
                else if (st === 'maintenance') maint++;
            });

            // Update counts if elements exist
            if (onlineCount) onlineCount.textContent = on;
            if (offlineCount) offlineCount.textContent = off;
            if (maintenanceCount) maintenanceCount.textContent = maint;
        }

        // Initialize statistics
        updateStatistics();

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
        setInterval(updateStatistics, 5000);

        // Toast critical events while on maps
        window.addEventListener('realtime-notification', (ev) => {
            const n = ev.detail || {};
            const type = (n.type || '').toLowerCase();
            if (type.includes('critical') || type.includes('offline') || type.includes('error')) {
                try { showRealtimeToast('ALERT: ' + (n.data?.message || 'Periksa peta'), 'bxs-error', '#EF4444'); } catch(_) {}
            }
        });

    </script>
    @endpush
</x-layouts.app>
