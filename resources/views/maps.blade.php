<x-layouts.app :title="__('Maps')">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <style>
        /* Container mengikuti pola halaman lain: padding internal, tanpa margin luar */
        .maps-container {
            display: flex;
            flex-direction: column;
            padding: 1rem;
            gap: 0.75rem;
        }

        /* Header: samakan skala/spacing seperti halaman lain */
        .maps-header {
            background: linear-gradient(145deg, #1a3c6c, #2a5a9c);
            color: #fff;
            padding: 14px 18px;
            border-radius: 12px;
            border: 1px solid #356bb5;
            box-shadow: 0 8px 20px rgba(0,0,0,.12);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .maps-title { font-size: 20px; font-weight: 700; }

        .maps-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0,0,0,.08);
        }
        .controls-left { flex: 1; display: flex; justify-content: flex-start; }
        .controls-right { display: flex; align-items: center; gap: 10px; margin-left: auto; }

        .search-box { position: relative; width: min(420px, 100%); }
        .search-input {
            width: 100%;
            padding: 10px 40px 10px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 22px;
            outline: none;
            transition: .2s;
        }
        .search-input:focus { border-color: #3a7ad9; box-shadow: 0 0 0 3px rgba(58,122,217,.15); }
        .search-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #6b7280; }
        .search-results { position: absolute; top: 110%; left: 0; right: 0; background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; box-shadow: 0 12px 24px rgba(0,0,0,.12); display: none; max-height: 320px; overflow: auto; z-index: 1000; }
        .search-results.active { display: block; }
        .search-item { padding: 10px 12px; cursor: pointer; border-bottom: 1px solid #f3f4f6; }
        .search-item:last-child { border-bottom: 0; }
        .search-item:hover { background: #f8fafc; }

        .layer-btn {
            padding: 8px 14px; border-radius: 10px; border: 2px solid transparent; background: #fff; cursor: pointer; font-weight: 600; transition: .2s; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 10px rgba(0,0,0,.08);
        }
        .layer-btn.active { background: linear-gradient(145deg, #2a5a9c, #3a7ad9); color: #fff; border-color: #3a7ad9; }

        .status-pill { width: 38px; height: 38px; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 6px 14px rgba(0,0,0,.18); display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 18px; cursor: pointer; transition: transform .15s; }
        .status-pill:hover { transform: translateY(-2px); }
        .pill-online { background: #22c55e; }
        .pill-offline { background: #ef4444; }
        .pill-maint { background: #f59e0b; }
        .pill-inactive { opacity: .45; filter: grayscale(30%); }

        .map-shell { position: relative; border: 1px solid #e5e7eb; border-radius: 14px; overflow: hidden; background: #fff; box-shadow: 0 10px 24px rgba(0,0,0,.12); }
        #map { width: 100%; height: 60vh; min-height: 420px; }

        /* Tombol Back saat room view */
        .back-btn { position: absolute; top: 10px; left: 10px; z-index: 500; display: none; }
        .back-btn button { padding: 8px 12px; border-radius: 8px; border: 0; background: #111827; color: #fff; display: inline-flex; gap: 6px; align-items: center; box-shadow: 0 6px 14px rgba(0,0,0,.25); cursor: pointer; }

        /* Popup Room & CCTV card */
        .popup-room-header { background: linear-gradient(145deg,#1a3c6c,#2a5a9c); color: #fff; padding: 10px 12px; border-radius: 8px; font-weight: 700; margin-bottom: 8px; }
        .cctv-card { border: 1px solid #e5e7eb; border-radius: 10px; padding: 10px; margin-bottom: 8px; background: linear-gradient(180deg,#fff,#f9fafb); box-shadow: 0 4px 10px rgba(0,0,0,.06); }
        .btn-live { width: 100%; padding: 8px; border-radius: 8px; border: none; color: #fff; background: linear-gradient(145deg,#2a5a9c,#3a7ad9); cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; justify-content: center; }

        /* Modal streaming */
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.85); display: none; align-items: center; justify-content: center; z-index: 10000; }
        .modal-overlay.active { display: flex; }
        .modal { width: min(1200px, 94vw); max-height: 92vh; background: #111; border-radius: 14px; overflow: hidden; box-shadow: 0 30px 80px rgba(0,0,0,.6); display: flex; flex-direction: column; }
        .modal-header { display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; background: linear-gradient(145deg, #1a3c6c, #2a5a9c); color: #fff; }
        .modal-actions { display: flex; gap: 8px; }
        .modal-btn { padding: 8px 12px; border-radius: 8px; border: none; color: #fff; background: #2563eb; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
        .modal-close { background: #ef4444; }
        .modal-body { padding: 10px; background: #000; }
        .player { width: 100%; height: min(70vh, 720px); background: #000; }
    </style>

    <div class="maps-container">
        <div class="maps-header">
            <h1 class="text-4xl font-bold mb-2 gradient-text-outline">Maps</h1>
        </div>

        <div class="maps-controls">
            <div class="controls-left">
                <div class="search-box">
                    <input id="search-input" class="px-3 py-2 rounded-lg bg-white/5 border-2 border-gray-300 dark:border-white/10 pr-10 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Cari gedung...">
                    <i class='bx bx-search search-icon'></i>
                    <div id="search-results" class="search-results"></div>
                </div>
            </div>
            <div class="controls-right">
                <button class="layer-btn active" data-layer="osm">OpenStreetMap</button>
                <button class="layer-btn" data-layer="satellite">Satellite</button>
                <div id="pill-online" class="status-pill pill-online" title="Online"><i class='bx bxs-check-circle'></i></div>
                <div id="pill-offline" class="status-pill pill-offline" title="Offline"><i class='bx bxs-x-circle'></i></div>
                <div id="pill-maint" class="status-pill pill-maint" title="Maintenance"><i class='bx bxs-error'></i></div>
            </div>
        </div>

        <div class="map-shell">
            <div class="back-btn" id="back-btn"><button type="button"><i class='bx bxs-chevron-left'></i> Kembali</button></div>
            <div id="map"></div>
        </div>
    </div>

    <!-- Streaming Modal -->
    <div id="stream-modal" class="modal-overlay" role="dialog" aria-modal="true">
        <div class="modal">
            <div class="modal-header">
                <div id="modal-title"><i class='bx bxs-videos'></i> Live Stream</div>
                <div class="modal-actions">
                    <button id="btn-start" class="modal-btn"><i class='bx bxs-play-circle'></i> Start</button>
                    <button id="btn-stop" class="modal-btn" style="background:#6b7280" disabled><i class='bx bxs-stop-circle'></i> Stop</button>
                    <button id="btn-shot" class="modal-btn" style="background:#10b981" disabled><i class='bx bxs-camera'></i> Shot</button>
                    <button id="btn-rec" class="modal-btn" style="background:#f59e0b" disabled><i class='bx bxs-radio-circle'></i> Record</button>
                    <button id="btn-close" class="modal-btn modal-close"><i class='bx bxs-x-circle'></i> Close</button>
                </div>
            </div>
            <div class="modal-body">
                <video id="player" class="player" controls playsinline></video>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
    <script>
        let map, osmLayer, satLayer;
        let buildings = [];
        let buildingMarkers = [];
        let roomMarkers = [];
        const activeStatuses = new Set(['online','offline','maintenance']);
        let inRoomView = false; let currentBuildingId = null;

        const CENTER = [-6.3326, 108.4582];

        document.addEventListener('DOMContentLoaded', () => {
            initMap();
            bindControls();
            loadData();
            // pastikan map ter-render
            setTimeout(() => { if (map) map.invalidateSize(); }, 150);
        });

        function initMap(){
            map = L.map('map', { zoomControl: true }).setView(CENTER, 15);
            osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(map);
            satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Tiles © Esri' });
            map.on('click', (e) => { if (inRoomView && !e.originalEvent.target.closest('.leaflet-marker-icon')) restoreBuildingView(); });
        }

        async function loadData(){
            try {
                const res = await fetch('/map-data');
                const json = await res.json();
                buildings = json.buildings || [];
                renderBuildings();
            } catch(err){ console.error(err); }
        }

        function renderBuildings(){
            // bersihkan room markers & tampilkan kembali building markers
            roomMarkers.forEach(m => map.removeLayer(m)); roomMarkers = [];
            buildingMarkers.forEach(m => map.removeLayer(m)); buildingMarkers = [];
            document.getElementById('back-btn').style.display = 'none';
            inRoomView = false; currentBuildingId = null;

            buildings.forEach((b) => {
                const lat = (b.latitude ?? CENTER[0]);
                const lng = (b.longitude ?? CENTER[1]);
                const icon = L.divIcon({ className: 'marker-building', html: `<div style=\"display:flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:50%;background:linear-gradient(145deg,#1a3c6c,#2a5a9c);border:3px solid #fff;box-shadow:0 8px 18px rgba(0,0,0,.35);color:#fff;\"><i class='bx bxs-buildings'></i></div>` });
                const mk = L.marker([lat,lng], { icon }).addTo(map).on('click', () => zoomToBuilding(b));
                mk.bindPopup(`<div style=\"min-width:220px\"><div class=\"popup-room-header\">${b.name}</div><div style=\"color:#334155;font-size:13px\">Klik untuk melihat ruangan dan CCTV</div></div>`);
                buildingMarkers.push(mk);
            });
        }

        function zoomToBuilding(b){
            const lat = b.latitude ?? CENTER[0];
            const lng = b.longitude ?? CENTER[1];
            map.setView([lat,lng], 18);
            // sembunyikan marker building, render room untuk gedung ini
            buildingMarkers.forEach(m => map.removeLayer(m));
            roomMarkers.forEach(m => map.removeLayer(m)); roomMarkers = [];
            (b.rooms||[]).forEach(r => renderRoom(r, b));
            inRoomView = true; currentBuildingId = b.id;
            document.getElementById('back-btn').style.display = 'block';
        }

        function renderRoom(r, b){
            const baseLat = b.latitude ?? CENTER[0];
            const baseLng = b.longitude ?? CENTER[1];
            const lat = r.latitude ?? (baseLat + (Math.random()-.5)*0.001);
            const lng = r.longitude ?? (baseLng + (Math.random()-.5)*0.001);
            const hasStatus = (r.cctvs||[]).some(c => activeStatuses.has(c.status));
            if(!hasStatus) return;
            const icon = L.divIcon({ className: 'marker-room', html: `<div style=\"display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:50%;background:#22c55e;border:3px solid #fff;box-shadow:0 6px 16px rgba(0,0,0,.28);color:#fff;\"><i class='bx bxs-store-alt'></i></div>` });
            const popupHtml = `
                <div style=\"min-width:260px\">
                    <div class=\"popup-room-header\">${r.name}</div>
                    ${(r.cctvs||[]).filter(c => activeStatuses.has(c.status)).map(c => `
                        <div class='cctv-card'>
                            <div style=\"font-weight:700;color:#1f2937;margin-bottom:6px;display:flex;align-items:center;gap:6px\"><i class='bx bxs-cctv'></i> ${c.name || 'CCTV'}</div>
                            <button class='btn-live' onclick=\"openStream(${c.id}, '${(r.name||'Room').replace(/'/g, "\\'")} - ${(c.name||'CCTV').replace(/'/g, "\\'")}')\"><i class='bx bxs-videos'></i> Live CCTV</button>
                        </div>
                    `).join('')}
                </div>`;
            const mk = L.marker([lat,lng], { icon }).addTo(map).bindPopup(popupHtml);
            roomMarkers.push(mk);
        }

        function restoreBuildingView(){ renderBuildings(); }

        function bindControls(){
            // Layer switch
            document.querySelectorAll('.layer-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.layer-btn').forEach(b=>b.classList.remove('active'));
                    btn.classList.add('active');
                    if(btn.dataset.layer === 'osm'){ map.removeLayer(satLayer); if (!map.hasLayer(osmLayer)) osmLayer.addTo(map); }
                    else { map.removeLayer(osmLayer); if (!map.hasLayer(satLayer)) satLayer.addTo(map); }
                    setTimeout(()=>map.invalidateSize(), 50);
                });
            });
            document.getElementById('back-btn').addEventListener('click', restoreBuildingView);

            // Status filter
            const toggle = (pill, status) => {
                pill.addEventListener('click', () => {
                    if(activeStatuses.has(status)) { activeStatuses.delete(status); pill.classList.add('pill-inactive'); }
                    else { activeStatuses.add(status); pill.classList.remove('pill-inactive'); }
                    // re-render hanya room gedung aktif
                    roomMarkers.forEach(m=>map.removeLayer(m)); roomMarkers=[];
                    if (inRoomView) {
                        const b = buildings.find(x => x.id === currentBuildingId);
                        if (b) (b.rooms||[]).forEach(r => renderRoom(r, b));
                    }
                });
            };
            toggle(document.getElementById('pill-online'),'online');
            toggle(document.getElementById('pill-offline'),'offline');
            toggle(document.getElementById('pill-maint'),'maintenance');

            // Search
            const input = document.getElementById('search-input');
            const results = document.getElementById('search-results');
            input.addEventListener('input', () => {
                const q = input.value.trim().toLowerCase();
                if(!q){ results.classList.remove('active'); return; }
                const list = buildings.filter(b => (b.name||'').toLowerCase().includes(q));
                results.innerHTML = list.map(b => `<div class='search-item' onclick='selectBuilding(${b.id})'><i class=\"bx bxs-building-house\"></i> ${b.name}</div>`).join('') || "<div class='search-item'>Tidak ada hasil</div>";
                results.classList.add('active');
            });
            document.addEventListener('click', (e)=>{ const box=document.querySelector('.search-box'); if(box && !box.contains(e.target)) results.classList.remove('active'); });
        }

        window.selectBuilding = function(id){
            const b = buildings.find(x=>x.id===id); if(!b) return;
            document.getElementById('search-results').classList.remove('active');
            document.getElementById('search-input').value = b.name;
            zoomToBuilding(b);
        }

        // Streaming logic
        let hls = null; let currentCctv = null;
        function openStream(id, title){
            currentCctv = id;
            document.getElementById('modal-title').innerHTML = `<i class='bx bxs-videos'></i> Live Stream - ${title}`;
            document.getElementById('stream-modal').classList.add('active');
            setStreamingButtons(true,false,false,false);
        }
        function setStreamingButtons(start, stop, shot, rec){
            document.getElementById('btn-start').disabled = !start;
            document.getElementById('btn-stop').disabled = !stop;
            document.getElementById('btn-shot').disabled = !shot;
            document.getElementById('btn-rec').disabled = !rec;
        }
        async function startStream(){
            if(!currentCctv) return;
            try{
                const res = await fetch(`/stream/${currentCctv}/start`, { method:'POST', headers:{ 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
                const json = await res.json();
                if(json.success && json.hls){
                    const video = document.getElementById('player');
                    if(Hls.isSupported()){
                        if(hls) hls.destroy();
                        hls = new Hls({ enableWorker:true, lowLatencyMode:true });
                        hls.loadSource(json.hls); hls.attachMedia(video);
                        hls.on(Hls.Events.MANIFEST_PARSED, () => video.play());
                    } else if(video.canPlayType('application/vnd.apple.mpegurl')){
                        video.src = json.hls; video.play();
                    }
                    setStreamingButtons(false,true,true,true);
                } else { alert('Gagal memulai stream'); }
            }catch(e){ console.error(e); alert('Gagal memulai stream'); }
        }
        async function stopStream(){ try{ if(currentCctv) await fetch(`/stream/${currentCctv}/stop`, { method:'POST', headers:{ 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } }); }catch(_){} if(hls){ hls.destroy(); hls=null; } const v=document.getElementById('player'); v.pause(); v.removeAttribute('src'); v.load(); setStreamingButtons(true,false,false,false); }
        async function takeSnapshot(){ if(!currentCctv) return; try{ await fetch(`/stream/${currentCctv}/snapshot`, { method:'POST', headers:{ 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } }); alert('Screenshot disimpan'); }catch(_){ alert('Gagal screenshot'); } }
        async function startRecording(){ if(!currentCctv) return; const d = prompt('Durasi (detik):','30'); if(!d) return; try{ await fetch(`/stream/${currentCctv}/record`, { method:'POST', headers:{ 'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: JSON.stringify({ duration: parseInt(d) }) }); alert('Recording dimulai'); }catch(_){ alert('Gagal record'); } }
        document.getElementById('btn-start').addEventListener('click', startStream);
        document.getElementById('btn-stop').addEventListener('click', stopStream);
        document.getElementById('btn-shot').addEventListener('click', takeSnapshot);
        document.getElementById('btn-rec').addEventListener('click', startRecording);
        document.getElementById('btn-close').addEventListener('click', () => { stopStream(); document.getElementById('stream-modal').classList.remove('active'); });
    </script>
</x-layouts.app>
