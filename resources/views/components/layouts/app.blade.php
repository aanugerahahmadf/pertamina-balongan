<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800 flex flex-col">
        <div class="flex flex-1">
            <!-- Desktop Sidebar -->
            <x-layouts.app.sidebar />

            <div class="flex flex-col flex-1 w-full">
                <div class="sticky top-0 z-10">
                    <x-layouts.app.header />
                </div>

                <main class="flex-1 px-4 lg:px-6 py-6 overflow-y-auto">
                    {{ $slot }}
                </main>

                <footer class="py-3 text-center text-xs text-zinc-500 dark:text-white/60 w-full border-t border-zinc-200 dark:border-zinc-700">
                    &copy; {{ date('Y') }} PT. Kilang Pertamina Internasional - Refinery Unit VI Balongan
                </footer>
            </div>
        </div>

        @fluxScripts
    </body>
</html>
