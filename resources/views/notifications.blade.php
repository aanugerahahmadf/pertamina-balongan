<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Notifications</title>
        <style>@import "tailwindcss";</style>
    </head>
    <body class="min-h-screen bg-[#0a0a0a] text-white">
        <div class="max-w-5xl mx-auto p-6">
            <h1 class="text-2xl font-semibold">Notifications</h1>
            <div id="list" class="mt-4 grid gap-2"></div>
        </div>
        <script>
            async function load(){
                const res = await fetch('/api/notifications');
                const data = await res.json();
                const wrap = document.getElementById('list');
                wrap.innerHTML = '';
                (data.items||[]).forEach(n => {
                    const d = document.createElement('div');
                    d.className = 'p-3 rounded-lg bg-white/5 border border-white/10 card-3d fade-in';
                    d.innerHTML = `<div class='text-xs text-white/60'>${n.type}</div><div class='text-sm'>${n.message||''}</div><div class='text-[11px] text-white/50 mt-1'>${n.created_at}</div>`;
                    wrap.appendChild(d);
                });
            }
            load();
        </script>
    </body>
</html>
