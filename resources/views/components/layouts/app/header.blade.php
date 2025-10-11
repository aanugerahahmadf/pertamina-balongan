<flux:header container class="border-b border-zinc-300 dark:border-zinc-600 bg-zinc-50 dark:bg-zinc-900 h-16" style="z-index: 1000; position: relative;">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

    <flux:spacer />

    <flux:navbar class="me-1.5 space-x-0.5 rtl:space-x-reverse py-0!">
        <flux:tooltip :content="__('Search')" position="bottom">
            <flux:navbar.item class="!h-10 [&>div>svg]:size-5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-600 rounded-md px-2 py-1 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors duration-200" :href="route('search.index')" :label="__('Search')">
                <x-vaadin-search class="inline-block w-5 h-5" />
            </flux:navbar.item>
        </flux:tooltip>

        <flux:tooltip :content="__('Notifications')" position="bottom">
            <flux:navbar.item class="!h-10 [&>div>svg]:size-5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-600 rounded-md px-2 py-1 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors duration-200" :href="route('notifications')" :label="__('Notifications')">
                <x-bxs-bell class="inline-block w-5 h-5" />
            </flux:navbar.item>
        </flux:tooltip>
    </flux:navbar>

    <!-- Desktop User Menu -->
    <flux:dropdown position="top" align="end">
        <flux:profile
            class="cursor-pointer border border-zinc-300 dark:border-zinc-600 rounded-full hover:border-zinc-400 dark:hover:border-zinc-500 transition-colors duration-200"
            :initials="auth()->user()->initials()"
            :src="auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : null"
        />

        <flux:menu>
            <flux:menu.radio.group>
                <div class="p-0 text-sm font-normal">
                    <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                        <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                            @if (auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            @endif
                        </span>

                        <div class="grid flex-1 text-start text-sm leading-tight">
                            <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                            <span class="truncate text-xs">{{ auth()->user()->email }}</span>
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
</flux:header>

<!-- Mobile Menu -->
<flux:sidebar stashable sticky class="lg:hidden border-e border-zinc-300 dark:border-zinc-600 bg-zinc-50 dark:bg-zinc-900">
    <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

    <flux:navlist variant="outline">
        <flux:navlist.group :heading="__('Platform')">
            <flux:navlist.item :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate class="border-b border-zinc-300 dark:border-zinc-600 py-3 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors duration-200">
                <x-bxs-dashboard class="inline-block w-5 h-5 me-2" /> {{ __('Dashboard') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('maps')" :current="request()->routeIs('maps')" wire:navigate class="border-b border-zinc-300 dark:border-zinc-600 py-3 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors duration-200">
                <x-bxs-map class="inline-block w-5 h-5 me-2" /> {{ __('Maps') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('locations')" :current="request()->routeIs('locations')" wire:navigate class="border-b border-zinc-300 dark:border-zinc-600 py-3 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors duration-200">
                <x-bxs-map class="inline-block w-5 h-5 me-2" /> {{ __('Location') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('contact')" :current="request()->routeIs('contact')" wire:navigate class="border-b border-zinc-300 dark:border-zinc-600 py-3 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors duration-200">
                <x-bxs-envelope class="inline-block w-5 h-5 me-2" /> {{ __('Contact') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('notifications')" :current="request()->routeIs('notifications')" wire:navigate class="border-b border-zinc-300 dark:border-zinc-600 py-3 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors duration-200">
                <x-bxs-bell class="inline-block w-5 h-5 me-2" /> {{ __('Notification') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('messages')" :current="request()->routeIs('messages')" wire:navigate class="border-b border-zinc-300 dark:border-zinc-600 py-3 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors duration-200">
                <x-bxs-message class="inline-block w-5 h-5 me-2" /> {{ __('Message') }}
            </flux:navlist.item>
        </flux:navlist.group>
    </flux:navlist>

    <flux:spacer />

    <flux:navlist variant="outline">
        <flux:navlist.item :href="route('settings.profile')" wire:navigate class="border-b border-zinc-300 dark:border-zinc-600 py-3 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors duration-200">
            <x-bxs-cog class="inline-block w-5 h-5 me-2" /> {{ __('Settings') }}
        </flux:navlist.item>
    </flux:navlist>
</flux:sidebar>
