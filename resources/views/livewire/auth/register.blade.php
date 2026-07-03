<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $showPassword = false;
    public bool $showConfirmPassword = false;

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirectIntended(route('dashboard', absolute: false), navigate: true);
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
    <x-auth-header :title="__('Creá tu cuenta estudiantil')" :description="__('Completá tus datos para empezar a inscribirte en talleres')" />

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-5">
        <!-- Name -->
        <div>
            <label for="name" class="field-label">{{ __('Nombre completo') }}</label>
            <input wire:model="name" id="name" type="text" required autofocus autocomplete="name" placeholder="Tu nombre completo" class="input-field">
            @error('name') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="field-label">{{ __('Correo electrónico') }}</label>
            <input wire:model="email" id="email" type="email" required autocomplete="email" placeholder="correo@estudiante.utn.edu.ar" class="input-field">
            @error('email') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="field-label">{{ __('Contraseña') }}</label>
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
                <input wire:model="password_confirmation" id="password_confirmation" type="{{ $showConfirmPassword ? 'text' : 'password' }}" required autocomplete="new-password" placeholder="Repetí tu contraseña" class="input-field pr-10">
                <button type="button" wire:click="toggleConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none" aria-label="Toggle confirm password visibility">
                    <i class="fas {{ $showConfirmPassword ? 'fa-eye-slash' : 'fa-eye' }} text-sm" aria-hidden="true"></i>
                </button>
            </div>
            @error('password_confirmation') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <!-- Submit Button -->
        <div class="mt-2">
            <button type="submit" class="btn-primary w-full relative">
                <span wire:loading.remove wire:target="register">{{ __('Crear Cuenta') }}</span>
                <span wire:loading wire:target="register" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ __('Creando...') }}
                </span>
            </button>
        </div>
    </form>

    <div class="mt-8 pt-6 border-t border-gray-100 text-center text-sm font-medium text-gray-500">
        {{ __('¿Ya tenés una cuenta?') }}
        <a href="{{ route('login') }}" wire:navigate class="font-bold text-utn-blue hover:text-utn-blue-vivid transition-colors ml-1">
            {{ __('Iniciá sesión acá') }}
        </a>
    </div>
</div>
