<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Location</title>
        <style>@import "tailwindcss";</style>
    </head>
    <body class="min-h-screen bg-[#0a0a0a] text-white">
        <div class="max-w-6xl mx-auto p-6">
            <div class="flex items-center justify-between gap-4">
                <h1 class="text-2xl font-semibold">Location</h1>
                <input id="q" class="px-3 py-2 rounded-lg bg-white/5 border border-white/10" placeholder="Cari gedung..." />
            </div>
            <div id="buildings" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-6"></div>
        </div>
        <script>
            let DATA = { buildings: [] };
            function el(html){ const t=document.createElement('template'); t.innerHTML=html.trim(); return t.content.firstChild; }

            async function fetchLocation(){
                const res = await fetch('/location-data');
                DATA = await res.json();
                renderBuildings(DATA.buildings||[]);
            }

            function renderBuildings(items){
                const wrap = document.getElementById('buildings');
                wrap.innerHTML = '';
                items.forEach(b => {
                    const card = el(`<div class="rounded-xl p-4 bg-white/5 border border-white/10 card-3d fade-in">
                        <div class="font-semibold">${b.name}</div>
                        <div class="text-white/60 text-sm mt-1">Rooms: ${b.rooms_count||0} | CCTVs: ${b.cctvs_count||0}</div>
                        <div class="mt-3 flex gap-2">
                            <button class="px-3 py-2 rounded-md btn-3d text-white text-sm" data-open-rooms="${b.id}">Rooms</button>
                            <a href="/maps" class="px-3 py-2 rounded-md glass text-white text-sm">Lihat di Maps</a>
                        </div>
                        <div class="mt-3 hidden" id="rooms-${b.id}"></div>
                    </div>`);
                    wrap.appendChild(card);
                });
            }

            function renderRooms(buildingId){
                const building = (DATA.buildings||[]).find(x=>x.id===buildingId);
                const container = document.getElementById(`rooms-${buildingId}`);
                if (!building || !container) return;
                container.classList.remove('hidden');
                const rooms = building.rooms || [];
                container.innerHTML = rooms.map(r => `
                    <div class="mt-2 rounded-lg p-3 bg-black/30 border border-white/10 card-3d fade-in">
                        <div class="flex items-center justify-between">
                            <div class="font-medium">${r.name}</div>
                            <button class="px-2 py-1 rounded btn-3d text-white text-xs" data-open-cctvs="${buildingId}:${r.id}">CCTV</button>
                        </div>
                        <div class="mt-2 hidden" id="cctvs-${buildingId}-${r.id}"></div>
                    </div>
                `).join('');
            }

            function renderCctvs(buildingId, roomId){
                const building = (DATA.buildings||[]).find(x=>x.id===buildingId);
                const room = (building?.rooms||[]).find(x=>x.id===roomId);
                const box = document.getElementById(`cctvs-${buildingId}-${roomId}`);
                if (!room || !box) return;
                box.classList.remove('hidden');
                const cctvs = room.cctvs || [];
                if (!cctvs.length){ box.innerHTML = `<div class='text-white/60 text-sm'>Tidak ada CCTV</div>`; return; }
                box.innerHTML = cctvs.map(c => `
                    <div class="mt-2 flex items-center justify-between rounded border border-white/10 bg-white/5 p-2 card-3d fade-in">
                        <div class="text-sm">${c.name||'CCTV'}</div>
                        <button class="px-2 py-1 rounded btn-3d text-white text-xs" data-live="${c.id}">Live</button>
                    </div>
                `).join('');
            }

            document.addEventListener('click', async (e) => {
                const live = e.target.closest('[data-live]');
                if (live){
                    const id = parseInt(live.getAttribute('data-live'));
                    const res = await fetch(`/stream/${id}/start`, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }});
                    const json = await res.json();
                    if (json.hls){
                        const w = window.open('', '_blank');
                        w.document.write(`<video src='${json.hls}' controls autoplay style='width:100%;height:100dvh;background:#000'></video>`);
                    }
                    return;
                }
                const openRooms = e.target.closest('[data-open-rooms]');
                if (openRooms){
                    renderRooms(parseInt(openRooms.getAttribute('data-open-rooms')));
                    return;
                }
                const openCctvs = e.target.closest('[data-open-cctvs]');
                if (openCctvs){
                    const [bid, rid] = openCctvs.getAttribute('data-open-cctvs').split(':').map(x=>parseInt(x));
                    renderCctvs(bid, rid);
                    return;
                }
            });

            document.getElementById('q').addEventListener('input', async (e)=>{
                const q = e.target.value.toLowerCase();
                const filtered = (DATA.buildings||[]).filter(b => (b.name||'').toLowerCase().includes(q));
                renderBuildings(filtered);
            });

            // realtime refresh
            window.addEventListener('cctv-status', async () => {
                await fetchLocation();
            });

            fetchLocation();
        </script>
    </body>
</html>
