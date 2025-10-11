<flux:sidebar sticky stashable class="border-e border-zinc-300 dark:border-zinc-600 bg-zinc-50 dark:bg-zinc-900 lg:w-64 lg:h-screen overflow-y-auto">
    <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

    <div class="flex justify-center py-4">
        <a href="{{ route('dashboard') }}" class="flex items-center justify-center" wire:navigate>
            <x-app-logo style="width: 140px; height: 100px;" />
        </a>
    </div>

    <flux:navlist variant="outline" class="flex-1">
        <flux:navlist.group :heading="__('Platform')" class="grid px-4">
            <flux:navlist.item :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate class="border border-zinc-300 dark:border-zinc-500 rounded-lg mb-2 font-bold hover:border-zinc-400 dark:hover:border-zinc-400 transition-colors duration-200">
                <x-bxs-dashboard class="inline-block w-5 h-5 shrink-0 me-2" /> {{ __('Dashboard') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('maps')" :current="request()->routeIs('maps')" wire:navigate class="border border-zinc-300 dark:border-zinc-500 rounded-lg mb-2 font-bold hover:border-zinc-400 dark:hover:border-zinc-400 transition-colors duration-200">
                <x-bxs-map class="inline-block w-5 h-5 shrink-0 me-2" /> {{ __('Maps') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('locations')" :current="request()->routeIs('locations')" wire:navigate class="border border-zinc-300 dark:border-zinc-500 rounded-lg mb-2 font-bold hover:border-zinc-400 dark:hover:border-zinc-400 transition-colors duration-200">
                <x-bxs-map class="inline-block w-5 h-5 shrink-0 me-2" /> {{ __('Location') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('contact')" :current="request()->routeIs('contact')" wire:navigate class="border border-zinc-300 dark:border-zinc-500 rounded-lg mb-2 font-bold hover:border-zinc-400 dark:hover:border-zinc-400 transition-colors duration-200">
                <x-bxs-envelope class="inline-block w-5 h-5 shrink-0 me-2" /> {{ __('Contact') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('notifications')" :current="request()->routeIs('notifications')" wire:navigate class="border border-zinc-300 dark:border-zinc-500 rounded-lg mb-2 font-bold hover:border-zinc-400 dark:hover:border-zinc-400 transition-colors duration-200">
                <x-bxs-bell class="inline-block w-5 h-5 shrink-0 me-2" /> {{ __('Notification') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('messages')" :current="request()->routeIs('messages')" wire:navigate class="border border-zinc-300 dark:border-zinc-500 rounded-lg mb-2 font-bold hover:border-zinc-400 dark:hover:border-zinc-400 transition-colors duration-200">
                <x-bxs-message class="inline-block w-5 h-5 shrink-0 me-2" /> {{ __('Message') }}
            </flux:navlist.item>
        </flux:navlist.group>
    </flux:navlist>

    <flux:spacer />

    <!-- Desktop User Menu -->
    @auth
        <flux:dropdown class="mb-4 mx-4" position="top" align="start">
            <flux:profile
                :name="auth()->user()->name ?? 'Guest'"
                :initials="auth()->user()?->initials() ?? 'GU'"
                :src="auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : null"
                icon:trailing="chevrons-up-down"
                class="border border-zinc-300 dark:border-zinc-600 rounded-lg p-2 hover:border-zinc-400 dark:hover:border-zinc-500 transition-colors duration-200"
                data-test="sidebar-menu-button"
            />

            <flux:menu class="w-[220px]">
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                @if (auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                                @else
                                    <span class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                        {{ auth()->user()?->initials() ?? 'GU' }}
                                    </span>
                                @endif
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
                    <flux:menu.item :href="route('settings.profile')" wire:navigate>
                        <x-bxs-cog class="inline-block w-5 h-5 me-2" /> {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" class="w-full" data-test="logout-button">
                        <x-bxs-log-out class="inline-block w-5 h-5 me-2" /> {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    @endauth
</flux:sidebar>
