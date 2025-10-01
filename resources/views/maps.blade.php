<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Maps</title>
        <style>@import "tailwindcss";</style>
        @vite('resources/js/app.js')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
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
    <body class="min-h-screen bg-black text-white">
        <div class="h-dvh w-full relative">
            <div class="map-controls">
                <input id="search" class="search" placeholder="Cari gedung..." />
                <div id="filter-online" class="chip" style="background:#065f46">Online</div>
                <div id="filter-offline" class="chip" style="background:#7f1d1d">Offline</div>
                <div id="filter-maint" class="chip" style="background:#78350f">Maintenance</div>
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
        </script>
    </body>
</html>
