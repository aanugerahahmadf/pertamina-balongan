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
                right: calc(12px + 18rem); /* Account for sidebar width */
            }
            .statistics-panel {
                left: calc(1rem + 18rem); /* Account for sidebar width */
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
    </style>
    @endpush

    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white font-sans">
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

            <!-- Enhanced Controls -->
            <div class="map-controls">
                <div class="search-container relative">
                    <i class="bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input id="search" class="search pl-10" placeholder="Cari gedung..." />
                    <div id="search-suggest" class="suggestions hidden"></div>
                </div>
                <div id="filter-online" class="chip active bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 shadow-lg hover:shadow-green-500/25 transform hover:scale-105 transition-all duration-300" style="cursor: pointer;">
                    <i class="bx bxs-video mr-1"></i> Online
                </div>
                <div id="filter-offline" class="chip active bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 shadow-lg hover:shadow-red-500/25 transform hover:scale-105 transition-all duration-300" style="cursor: pointer;">
                    <i class="bx bxs-error-circle mr-1"></i> Offline
                </div>
                <div id="filter-maint" class="chip active bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 shadow-lg hover:shadow-yellow-500/25 transform hover:scale-105 transition-all duration-300" style="cursor: pointer;">
                    <i class="bx bxs-wrench mr-1"></i> Maintenance
                </div>
                <div class="chip bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 shadow-lg hover:shadow-blue-500/25 transform hover:scale-105 transition-all duration-300" onclick="toggleAllFilters()" style="cursor: pointer;">
                    <i class="bx bxs-refresh mr-1"></i> Reset
                </div>
            </div>

            <!-- Statistics Panel -->
            <div class="absolute top-4 left-4 z-50 bg-black/80 backdrop-blur-md rounded-xl p-4 border border-white/10 card-3d statistics-panel">
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="flex items-center justify-center mb-1">
                            <i class="bx bxs-video text-green-400 text-lg mr-1"></i>
                            <div class="text-2xl font-bold text-green-400" id="online-count">0</div>
                        </div>
                        <div class="text-xs text-gray-300">Online</div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-center justify-center mb-1">
                            <i class="bx bxs-error-circle text-red-400 text-lg mr-1"></i>
                            <div class="text-2xl font-bold text-red-400" id="offline-count">0</div>
                        </div>
                        <div class="text-xs text-gray-300">Offline</div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-center justify-center mb-1">
                            <i class="bx bxs-wrench text-yellow-400 text-lg mr-1"></i>
                            <div class="text-2xl font-bold text-yellow-400" id="maintenance-count">0</div>
                        </div>
                        <div class="text-xs text-gray-300">Maintenance</div>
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
        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' });
        const sat = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3'], attribution: '© Google' });
        osm.addTo(map);
        L.control.layers({ 'OpenStreetMap': osm, 'Satellite': sat }).addTo(map);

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

        function resolveIconUrl(entity){
            return entity?.marker_icon || entity?.icon_url || entity?.icon || null;
        }

        function addBuilding(b){
            if (b.latitude == null || b.longitude == null) return;
            const bIcon = resolveIconUrl(b);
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
                const rIcon = resolveIconUrl(r);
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
            updateStatistics();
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
                    const html = `<!DOCTYPE html><html><head><meta charset=\"utf-8\"><meta name=\"viewport\" content=\"width=device-width, initial-scale=1\"><title>Live Stream</title><style>body{margin:0;background:#0b0b0b;color:#fff;font-family:ui-sans-serif,system-ui,Segoe UI,Roboto}.wrap{display:flex;flex-direction:column;height:100dvh}.toolbar{display:flex;gap:10px;padding:10px;background:rgba(255,255,255,.06);border-bottom:1px solid rgba(255,255,255,.12);backdrop-filter:blur(8px)}.btn{appearance:none;border:0;border-radius:10px;padding:10px 14px;font-weight:700;cursor:pointer;box-shadow:0 6px 16px rgba(0,0,0,.3)}.btn.rec{background:linear-gradient(135deg,#ef4444,#b91c1c);color:#fff}.btn.stop{background:linear-gradient(135deg,#f59e0b,#b45309);color:#fff}.btn.snap{background:linear-gradient(135deg,#10b981,#059669);color:#fff}video{width:100%;height:100%;background:#000}.stage{flex:1;min-height:0}a.dl{color:#93c5fd;text-decoration:none;margin-left:8px}</style></head><body><div class=\"wrap\"><div class=\"toolbar\"><button class=\"btn rec\" id=\"startRec\">Start Record</button><button class=\"btn stop\" id=\"stopRec\" disabled>Stop Record</button><button class=\"btn snap\" id=\"shot\">Screenshot</button><span id=\"status\" style=\"margin-left:auto;opacity:.8;font-size:12px\">Ready</span></div><div class=\"stage\"><video id=\"v\" src=\"${json.hls}\" controls autoplay playsinline></video></div></div><script>const vid=document.getElementById('v');const startBtn=document.getElementById('startRec');const stopBtn=document.getElementById('stopRec');const shotBtn=document.getElementById('shot');const status=document.getElementById('status');let mediaRecorder;let chunks=[];function setStatus(t){status.textContent=t;}startBtn.addEventListener('click',async()=>{try{const stream=vid.captureStream?vid.captureStream():vid.mozCaptureStream();mediaRecorder=new MediaRecorder(stream,{mimeType:'video/webm;codecs=vp9'});chunks=[];mediaRecorder.ondataavailable=e=>{if(e.data&&e.data.size)chunks.push(e.data);};mediaRecorder.onstop=()=>{const blob=new Blob(chunks,{type:'video/webm'});const url=URL.createObjectURL(blob);const a=document.createElement('a');a.href=url;a.download='recording.webm';a.className='dl';a.textContent='Download recording';status.innerHTML='Recorded '+(blob.size/1024/1024).toFixed(2)+' MB';status.appendChild(a);};mediaRecorder.start();startBtn.disabled=true;stopBtn.disabled=false;setStatus('Recording...');}catch(err){setStatus('Recorder not supported');}});stopBtn.addEventListener('click',()=>{try{mediaRecorder?.stop();}catch(_){}startBtn.disabled=false;stopBtn.disabled=true;});shotBtn.addEventListener('click',()=>{try{const c=document.createElement('canvas');c.width=vid.videoWidth;c.height=vid.videoHeight;const ctx=c.getContext('2d');ctx.drawImage(vid,0,0,c.width,c.height);c.toBlob(b=>{const u=URL.createObjectURL(b);const a=document.createElement('a');a.href=u;a.download='snapshot.png';a.click();},'image/png');setStatus('Screenshot saved');}catch(_){setStatus('Cannot capture frame');}});</script></body></html>`;
                    w.document.write(html);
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
            if (!(onlineCount && offlineCount && maintenanceCount)) return;

            let on = 0, off = 0, maint = 0;
            cctvMarkers.forEach(m => {
                const st = m.options._status;
                if (st === 'online') on++;
                else if (st === 'offline') off++;
                else if (st === 'maintenance') maint++;
            });
            onlineCount.textContent = on;
            offlineCount.textContent = off;
            maintenanceCount.textContent = maint;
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

        function updateActiveStatuses(){
            const next = new Set();
            if (document.getElementById('filter-online').classList.contains('active')) next.add('online');
            if (document.getElementById('filter-offline').classList.contains('active')) next.add('offline');
            if (document.getElementById('filter-maint').classList.contains('active')) next.add('maintenance');
            activeStatuses = next.size ? next : new Set(['online','offline','maintenance']);
            // Refresh markers to reflect new statuses
            fetch('/map-data').then(r=>r.json()).then(data=>{
                cctvMarkers.forEach(m => map.removeLayer(m));
                cctvMarkers.length = 0;
                (data.buildings||[]).forEach(b=> addCctvs(b.cctvs||[]));
            });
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
        setInterval(updateStatistics, 5000);

        // Toast critical events while on maps
        window.addEventListener('realtime-notification', (ev) => {
            const n = ev.detail || {};
            const type = (n.type || '').toLowerCase();
            if (type.includes('critical') || type.includes('offline') || type.includes('error')) {
                try { showRealtimeToast('ALERT: ' + (n.data?.message || 'Periksa peta'), 'bxs-error', '#EF4444'); } catch(_) {}
            }
        });

        // Initialize statistics
        updateStatistics();
    </script>
    @endpush
</x-layouts.app>
