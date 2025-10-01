<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Messages</title>
        <style>@import "tailwindcss";</style>
    </head>
    <body class="min-h-screen bg-[#0a0a0a] text-white">
        <div class="max-w-5xl mx-auto p-6">
            <h1 class="text-2xl font-semibold">Messages</h1>
            @if (session('status'))
                <div class="mt-2 text-emerald-400 text-sm fade-in">{{ session('status') }}</div>
            @endif
            <form method="POST" action="{{ route('messages.store') }}" class="mt-4 grid gap-3 bg-white/5 border border-white/10 p-4 rounded-xl card-3d fade-in">
                @csrf
                <div>
                    <label class="text-xs text-white/60">Kirim ke</label>
                    <select name="to_user_id" class="w-full bg-black/30 border border-white/10 rounded-md px-3 py-2">
                        @foreach(($users ?? []) as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs text-white/60">Pesan</label>
                    <textarea name="body" class="w-full bg-black/30 border border-white/10 rounded-md px-3 py-2" rows="3"></textarea>
                </div>
                <div>
                    <button class="px-3 py-2 rounded-md btn-3d text-white text-sm">Kirim</button>
                </div>
            </form>

            <div class="mt-6 grid gap-2">
                @foreach(($messages ?? []) as $m)
                    <div class="p-3 rounded-lg bg-white/5 border border-white/10 card-3d fade-in">
                        <div class="text-xs text-white/60">{{ $m->fromUser->name }} → {{ $m->toUser->name }}</div>
                        <div class="text-sm">{{ $m->body }}</div>
                        <div class="text-[11px] text-white/50 mt-1">{{ $m->created_at->diffForHumans() }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </body>
</html>
