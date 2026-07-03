<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $showPassword = false;
    public bool $showConfirmPassword = false;

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;

        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status != Password::PasswordReset) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }

    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }

    public function toggleConfirmPassword()
    {
        $this->showConfirmPassword = !$this->showConfirmPassword;
    }
}; ?>

<div class="flex flex-col w-full">
    <x-auth-header :title="__('Restablecer contraseña')" :description="__('Ingresá tu nueva contraseña a continuación')" />

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="resetPassword" class="flex flex-col gap-5">
        <!-- Email Address -->
        <div>
            <label for="email" class="field-label">{{ __('Correo electrónico') }}</label>
            <input wire:model="email" id="email" type="email" required autocomplete="email" class="input-field">
            @error('email') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="field-label">{{ __('Nueva contraseña') }}</label>
            <div class="relative">
                <input wire:model="password" id="password" type="{{ $showPassword ? 'text' : 'password' }}" required autocomplete="new-password" placeholder="Mínimo 8 caracteres" class="input-field pr-10">
                <button type="button" wire:click="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none" aria-label="Toggle password visibility">
                    <i class="fas {{ $showPassword ? 'fa-eye-slash' : 'fa-eye' }} text-sm" aria-hidden="true"></i>
                </button>
            </div>
            @error('password') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="field-label">{{ __('Confirmar contraseña') }}</label>
            <div class="relative">
                <input wire:model="password_confirmation" id="password_confirmation" type="{{ $showConfirmPassword ? 'text' : 'password' }}" required autocomplete="new-password" placeholder="Repetí tu nueva contraseña" class="input-field pr-10">
                <button type="button" wire:click="toggleConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none" aria-label="Toggle confirm password visibility">
                    <i class="fas {{ $showConfirmPassword ? 'fa-eye-slash' : 'fa-eye' }} text-sm" aria-hidden="true"></i>
                </button>
            </div>
            @error('password_confirmation') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <!-- Submit Button -->
        <div class="mt-2">
            <button type="submit" class="btn-primary w-full relative">
                <span wire:loading.remove wire:target="resetPassword">{{ __('Restablecer contraseña') }}</span>
                <span wire:loading wire:target="resetPassword" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ __('Procesando...') }}
                </span>
            </button>
        </div>
    </form>
</div>
