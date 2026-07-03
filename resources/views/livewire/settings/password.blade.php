<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.dashboard')] class extends Component {
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');
            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section class="w-full">
    <x-settings.layout heading="Actualizar contraseña" subheading="Asegúrate de que tu cuenta esté usando una contraseña larga y aleatoria para mantenerte seguro">
        <div class="card p-6 md:p-8">
            <form wire:submit="updatePassword" class="space-y-6">
                <div>
                    <label for="current_password" class="field-label">Contraseña actual</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm" aria-hidden="true"></i>
                        <input id="current_password" type="password" wire:model="current_password" class="input-field pl-10" required autocomplete="current-password">
                    </div>
                    @error('current_password') <span class="field-error mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="password" class="field-label">Nueva contraseña</label>
                    <div class="relative">
                        <i class="fas fa-key absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm" aria-hidden="true"></i>
                        <input id="password" type="password" wire:model="password" class="input-field pl-10" required autocomplete="new-password">
                    </div>
                    @error('password') <span class="field-error mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="field-label">Confirmar contraseña</label>
                    <div class="relative">
                        <i class="fas fa-check-double absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm" aria-hidden="true"></i>
                        <input id="password_confirmation" type="password" wire:model="password_confirmation" class="input-field pl-10" required autocomplete="new-password">
                    </div>
                    @error('password_confirmation') <span class="field-error mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2 flex items-center justify-end gap-4 border-t border-gray-100">
                    <x-action-message class="text-sm text-gray-500" on="password-updated">
                        <i class="fas fa-check text-green-500 mr-1" aria-hidden="true"></i> Guardado.
                    </x-action-message>
                    <button type="submit" class="btn-primary">
                        Guardar contraseña
                    </button>
                </div>
            </form>
        </div>
    </x-settings.layout>
</section>
