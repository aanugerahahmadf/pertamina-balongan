<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 lg:w-72 lg:min-w-72">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    <flux:navlist.item :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        <x-bx-home class="inline me-2" /> {{ __('Dashboard') }}
                    </flux:navlist.item>
                    <flux:navlist.item :href="route('maps')" :current="request()->routeIs('maps')" wire:navigate>
                        <x-bx-map class="inline me-2" /> {{ __('Maps') }}
                    </flux:navlist.item>
                    <flux:navlist.item :href="route('locations')" :current="request()->routeIs('locations')" wire:navigate>
                        <x-bx-map class="inline me-2" /> {{ __('Location') }}
                    </flux:navlist.item>
                    <flux:navlist.item :href="route('contact')" :current="request()->routeIs('contact')" wire:navigate>
                        <x-bx-envelope class="inline me-2" /> {{ __('Contact') }}
                    </flux:navlist.item>
                    <flux:navlist.item :href="route('notifications')" :current="request()->routeIs('notifications')" wire:navigate>
                        <x-bx-bell class="inline me-2" /> {{ __('Notification') }}
                    </flux:navlist.item>
                    <flux:navlist.item :href="route('messages')" :current="request()->routeIs('messages')" wire:navigate>
                        <x-bx-message-square-dots class="inline me-2" /> {{ __('Message') }}
                    </flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            <!-- Desktop User Menu -->
            @auth
                <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                    <flux:profile
                        :name="auth()->user()->name ?? 'Guest'"
                        :initials="auth()->user()?->initials() ?? 'GU'"
                        icon:trailing="chevrons-up-down"
                        data-test="sidebar-menu-button"
                    />

                    <flux:menu class="w-[220px]">
                        <flux:menu.radio.group>
                            <div class="p-0 text-sm font-normal">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                    <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                        <span
                                            class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                        >
                                            {{ auth()->user()?->initials() ?? 'GU' }}
                                        </span>
                                    </span>

                                    <div class="grid flex-1 text-start text-sm leading-tight">
                                        <span class="truncate font-semibold">{{ auth()->user()->name ?? 'Guest' }}</span>
                                        <span class="truncate text-xs">{{ auth()->user()->email ?? '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.radio.group>
                            <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                                {{ __('Log Out') }}
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            @else
                <div class="hidden lg:flex items-center gap-2">
                    <a href="{{ route('login') }}" class="text-sm font-medium px-3 py-1.5 rounded-lg bg-zinc-200 hover:bg-zinc-300 dark:bg-zinc-800 dark:hover:bg-zinc-700" wire:navigate>{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium px-3 py-1.5 rounded-lg bg-red-600 text-white hover:bg-red-500" wire:navigate>{{ __('Register') }}</a>
                </div>
            @endauth
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            @auth
                <flux:dropdown position="top" align="end">
                    <flux:profile
                        :initials="auth()->user()?->initials() ?? 'GU'"
                        icon-trailing="chevron-down"
                    />

                    <flux:menu>
                        <flux:menu.radio.group>
                            <div class="p-0 text-sm font-normal">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                    <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                        <span
                                            class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                        >
                                            {{ auth()->user()?->initials() ?? 'GU' }}
                                        </span>
                                    </span>

                                    <div class="grid flex-1 text-start text-sm leading-tight">
                                        <span class="truncate font-semibold">{{ auth()->user()->name ?? 'Guest' }}</span>
                                        <span class="truncate text-xs">{{ auth()->user()->email ?? '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.radio.group>
                            <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                                {{ __('Log Out') }}
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            @else
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="text-sm font-medium px-3 py-1.5 rounded-lg bg-zinc-200 hover:bg-zinc-300 dark:bg-zinc-800 dark:hover:bg-zinc-700" wire:navigate>{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium px-3 py-1.5 rounded-lg bg-red-600 text-white hover:bg-red-500" wire:navigate>{{ __('Register') }}</a>
                </div>
            @endauth
        </flux:header>

        <div class="container mx-auto max-w-screen-xl px-4 lg:px-6">
            {{ $slot }}
        </div>

        <footer class="mt-6 py-3 text-center text-xs text-zinc-500 dark:text-white/60">
            © Kilang Pertamina Internasional
        </footer>

        @fluxScripts
    </body>
</html>
