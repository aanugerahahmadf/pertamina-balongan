<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new #[Title('Settings')] class extends Component {
    use WithFileUploads;

    public string $name = '';
    public string $username = '';
    public string $email = '';
    public string $place_of_birth = '';
    public string $city = '';
    public string $date_of_birth = '';
    public string $phone_number = '';
    public $avatar;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->username = Auth::user()->username;
        $this->email = Auth::user()->email;
        $this->place_of_birth = Auth::user()->place_of_birth ?? '';
        $this->city = Auth::user()->city ?? '';
        $this->date_of_birth = Auth::user()->date_of_birth ? Auth::user()->date_of_birth->format('Y-m-d') : '';
        $this->phone_number = Auth::user()->phone_number ?? '';
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'max:51200'], // 50MB Max (51200 KB)
        ]);

        // Handle avatar upload
        if ($this->avatar) {
            $validated['avatar'] = $this->avatar->store('avatars', 'public');
        }

        // Handle empty date of birth
        if (empty($validated['date_of_birth'])) {
            $validated['date_of_birth'] = null;
        }

        // Handle empty place of birth
        if (empty($validated['place_of_birth'])) {
            $validated['place_of_birth'] = null;
        }

        // Handle empty city
        if (empty($validated['city'])) {
            $validated['city'] = null;
        }

        // Handle empty phone number
        if (empty($validated['phone_number'])) {
            $validated['phone_number'] = null;
        }

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your name and email address')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <!-- Avatar -->
            <div>
                <flux:label>{{ __('Profile Photo') }}</flux:label>
                <div class="flex items-center gap-6 mt-2">
                    <!-- Current avatar preview -->
                    <div class="relative">
                        @if (Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <div class="w-16 h-16 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-white font-bold">
                                {{ Auth::user()->initials() }}
                            </div>
                        @endif
                    </div>

                    <!-- File upload -->
                    <div class="flex-1">
                        <flux:input.file
                            wire:model="avatar"
                            accept="image/*"
                        />
                        <flux:text class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            {{ __('JPG, PNG, or GIF. Max 50MB.') }}
                        </flux:text>
                        @error('avatar')
                            <flux:text class="mt-1 text-sm text-red-500">{{ $message }}</flux:text>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Name -->
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />

            <!-- Username -->
            <flux:input wire:model="username" :label="__('Username')" type="text" required autocomplete="username" />

            <!-- Place of Birth -->
            <flux:input wire:model="place_of_birth" :label="__('Tempat Lahir')" type="text" autocomplete="place_of_birth" />

            <!-- City -->
            <flux:input wire:model="city" :label="__('Kota')" type="text" autocomplete="city" />

            <!-- Date of Birth -->
            <div>
                <flux:label for="date_of_birth">{{ __('Tanggal Lahir') }}</flux:label>
                <input
                    wire:model="date_of_birth"
                    id="date_of_birth"
                    type="date"
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-zinc-100 dark:bg-zinc-800 focus:ring-2 focus:ring-blue-500 focus:ring-offset-0 focus:ring-offset-white dark:focus:ring-offset-zinc-900 focus:outline-none py-3 px-4 text-zinc-900 dark:text-white placeholder-zinc-500 dark:placeholder-zinc-400 transition duration-200"
                />
            </div>

            <!-- Phone Number -->
            <flux:input wire:model="phone_number" :label="__('No. Handphone / WhatsApp')" type="text" autocomplete="phone_number" />

            <!-- Email -->
            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>
