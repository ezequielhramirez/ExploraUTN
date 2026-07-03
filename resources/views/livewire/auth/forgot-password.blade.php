<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('Te enviamos un enlace de recuperación si la cuenta existe.'));
    }
}; ?>

<div class="flex flex-col w-full">
    <x-auth-header :title="__('Recuperá tu contraseña')" :description="__('Ingresá tu correo y te enviaremos un enlace para restablecerla')" />

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-5">
        <div>
            <label for="email" class="field-label">{{ __('Correo electrónico') }}</label>
            <input wire:model="email" id="email" type="email" required autofocus autocomplete="email" placeholder="correo@utn.edu.ar" class="input-field">
            @error('email') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="mt-2">
            <button type="submit" class="btn-primary w-full relative">
                <span wire:loading.remove wire:target="sendPasswordResetLink">{{ __('Enviar enlace de recuperación') }}</span>
                <span wire:loading wire:target="sendPasswordResetLink" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ __('Enviando...') }}
                </span>
            </button>
        </div>
    </form>

    <div class="mt-8 pt-6 border-t border-gray-100 text-center text-sm font-medium text-gray-500">
        {{ __('¿Recordaste tu contraseña?') }}
        <a href="{{ route('login') }}" wire:navigate class="font-bold text-utn-blue hover:text-utn-blue-vivid transition-colors ml-1">
            {{ __('Volver al login') }}
        </a>
    </div>
</div>
