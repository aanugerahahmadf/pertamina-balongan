<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white antialiased dark:bg-linear-to-b dark:from-neutral-950 dark:to-neutral-900 flex flex-col">
        <div class="flex flex-col min-h-screen">
            <!-- Main Content -->
            <main class="flex-1 flex items-center justify-center p-6 md:p-10">
                <div class="w-full max-w-sm">
                    <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium mb-6" wire:navigate>
                        <span class="flex h-9 w-9 items-center justify-center rounded-md">
                            <x-app-logo-icon class="size-9 fill-current text-black dark:text-white" />
                        </span>
                        <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
                    </a>
                    <div class="flex flex-col gap-6">
                        {{ $slot }}
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="mt-auto py-3 text-center text-xs text-zinc-500 dark:text-white/60">
                © Kilang Pertamina Internasional
            </footer>
        </div>

        @fluxScripts
    </body>
</html>
