<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;
    public bool $showPassword = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }

    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }
}; ?>

<div class="flex flex-col w-full">
    <x-auth-header :title="__('Iniciá sesión en tu cuenta')" :description="__('Ingresá tu correo y contraseña para continuar')" />

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="flex flex-col gap-5">
        <!-- Email Address -->
        <div>
            <label for="email" class="field-label">{{ __('Correo electrónico') }}</label>
            <input wire:model="email" id="email" type="email" required autofocus autocomplete="email" placeholder="correo@utn.edu.ar" class="input-field">
            @error('email') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="field-label !mb-0">{{ __('Contraseña') }}</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" wire:navigate class="text-[11px] font-semibold text-utn-blue-vivid hover:text-utn-blue transition-colors">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif
            </div>
            <div class="relative">
                <input wire:model="password" id="password" type="{{ $showPassword ? 'text' : 'password' }}" required autocomplete="current-password" placeholder="Tu contraseña" class="input-field pr-10">
                <button type="button" wire:click="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none" aria-label="Toggle password visibility">
                    <i class="fas {{ $showPassword ? 'fa-eye-slash' : 'fa-eye' }} text-sm" aria-hidden="true"></i>
                </button>
            </div>
            @error('password') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <!-- Remember Me -->
        <label class="flex items-center gap-2.5 cursor-pointer w-fit mt-1">
            <input wire:model="remember" type="checkbox" class="checkbox-field">
            <span class="text-sm font-medium text-gray-700">{{ __('Recordarme') }}</span>
        </label>

        <!-- Submit Button -->
        <div class="mt-2">
            <button type="submit" class="btn-primary w-full relative">
                <span wire:loading.remove wire:target="login">{{ __('Iniciar Sesión') }}</span>
                <span wire:loading wire:target="login" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ __('Iniciando...') }}
                </span>
            </button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="mt-8 pt-6 border-t border-gray-100 text-center text-sm font-medium text-gray-500">
            {{ __('¿No tenés una cuenta?') }}
            <a href="{{ route('register') }}" wire:navigate class="font-bold text-utn-blue hover:text-utn-blue-vivid transition-colors ml-1">
                {{ __('Registrate acá') }}
            </a>
        </div>
    @endif
</div>
