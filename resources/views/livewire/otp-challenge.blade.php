<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $otp = '';
    public string $email = '';
    public string $message = '';
    public string $messageType = 'info';

    public function mount()
    {
        // Check if we have a user ID in the session
        $userId = Session::get('login.id');

        if (!$userId) {
            // No user ID in session, redirect to login
            $this->redirect(route('login'), navigate: true);
            return;
        }

        // Get the user
        $user = User::find($userId);

        if (!$user) {
            // User not found, redirect to login
            $this->redirect(route('login'), navigate: true);
            return;
        }

        $this->email = $user->email;
    }

    /**
     * Verify the OTP entered by the user
     */
    public function verifyOtp()
    {
        $this->validate([
            'otp' => 'required|digits:6',
        ]);

        // Get user ID from session
        $userId = Session::get('login.id');

        if (!$userId) {
            $this->message = 'Session expired. Please log in again.';
            $this->messageType = 'error';
            return;
        }

        // Find user
        $user = User::find($userId);

        if (!$user) {
            $this->message = 'User not found. Please log in again.';
            $this->messageType = 'error';
            return;
        }

        // Check if OTP exists and is not expired
        if (!$user->otp_code || !$user->otp_expires_at || now()->isAfter($user->otp_expires_at)) {
            $this->message = 'OTP has expired. Please log in again to request a new one.';
            $this->messageType = 'error';
            return;
        }

        // Verify OTP
        if (!password_verify($this->otp, $user->otp_code)) {
            $this->message = 'Invalid OTP. Please try again.';
            $this->messageType = 'error';
            return;
        }

        // OTP is valid, clear OTP data
        $user->update([
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        // Get remember preference from session
        $remember = Session::get('login.remember', false);

        // Log the user in
        Auth::login($user, $remember);

        // Clear login session data
        Session::forget(['login.id', 'login.remember']);

        // Regenerate session
        Session::regenerate();

        $this->message = 'OTP verified successfully. You are now logged in.';
        $this->messageType = 'success';

        // Redirect to dashboard
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    /**
     * Cancel login and return to login page
     */
    public function cancel()
    {
        // Clear login session data
        Session::forget(['login.id', 'login.remember']);

        // Redirect to login
        $this->redirect(route('login'), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header
        :title="__('OTP Verification')"
        :description="__('Enter the OTP code sent to your email address')"
    />

    <!-- Message Display -->
    @if ($message)
        <div class="p-4 rounded-lg text-center
            @if ($messageType === 'success') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
            @elseif ($messageType === 'error') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
            @else bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 @endif">
            {{ $message }}
        </div>
    @endif

    <form method="POST" wire:submit.prevent="verifyOtp" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('Email address')"
            type="email"
            disabled
        />

        <!-- OTP Input -->
        <div class="relative">
            <flux:input
                wire:model="otp"
                :label="__('OTP Code')"
                type="text"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="6"
                required
                autocomplete="one-time-code"
                placeholder="123456"
            />

            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Enter the 6-digit code sent to your email
            </div>
        </div>

        <div class="flex flex-col gap-3">
            <flux:button
                variant="primary"
                type="submit"
                class="w-full"
            >
                {{ __('Verify OTP') }}
            </flux:button>

            <flux:button
                wire:click="cancel"
                variant="ghost"
                class="w-full"
                type="button"
            >
                {{ __('Cancel') }}
            </flux:button>
        </div>
    </form>
</div>
