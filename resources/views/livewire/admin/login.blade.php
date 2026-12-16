<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Title('Admin Login')] class extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public function authenticate(): void
    {
        $credentials = $this->validate();

        if (! Auth::attempt($credentials)) {
            $this->addError('email', 'These credentials do not match our records.');

            return;
        }

        session()->regenerate();

        $this->redirect(route('admin.appointments.index'), navigate: true);
    }
}; ?>

<div class="min-h-screen flex items-center justify-center px-4 bg-slate-950 relative overflow-hidden">
    <!-- Subtle background grid -->
    <div class="absolute inset-0 opacity-5 pointer-events-none">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="login-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#login-grid)" />
        </svg>
    </div>

    <div class="relative z-10 w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-slate-900 via-[#0D2238] to-[#1a3857] text-white p-6">
                <div class="w-11 h-11 rounded-xl bg-rose-700 flex items-center justify-center mb-3">
                    <x-lucide-heart-pulse class="w-6 h-6 text-white" />
                </div>
                <h1 class="text-2xl font-bold font-display tracking-tight">Admin Login</h1>
                <p class="text-slate-300 text-sm mt-1">Restricted area — clinic staff only.</p>
            </div>

            <form wire:submit="authenticate" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email</label>
                    <input
                        type="email"
                        wire:model="email"
                        autocomplete="username"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                    />
                    @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Password</label>
                    <input
                        type="password"
                        wire:model="password"
                        autocomplete="current-password"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                    />
                    @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="authenticate"
                    class="w-full px-6 py-2.5 disabled:opacity-50 bg-rose-700 hover:bg-rose-800 text-white rounded-lg font-semibold text-sm transition shadow-md cursor-pointer"
                >
                    Sign In
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-500 mt-4">© {{ date('Y') }} Dr. Arun Kumar A — Vascular &amp; Endovascular Surgery</p>
    </div>
</div>
