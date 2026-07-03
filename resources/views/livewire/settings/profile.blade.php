<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.dashboard')] class extends Component {
    use WithFileUploads;

    public string $name = '';
    public string $email = '';
    public $photo = null;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Sube y guarda la foto de perfil del usuario autenticado, reemplazando la anterior si existía.
     */
    public function updatePhoto(): void
    {
        $this->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = Auth::user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->profile_photo_path = $this->photo->store('profile-photos', 'public');
        $user->save();

        $this->photo = null;

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Quita la foto de perfil y vuelve al avatar con las iniciales.
     */
    public function removePhoto(): void
    {
        $user = Auth::user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $user->profile_photo_path = null;
            $user->save();
        }

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
        ]);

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
    <x-settings.layout heading="Perfil" subheading="Actualiza tu nombre y correo electrónico">
        <div class="card p-6 md:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center gap-6 mb-8">
                <div class="relative shrink-0">
                    @if ($photo && $photo->isPreviewable())
                        <img src="{{ $photo->temporaryUrl() }}" class="w-20 h-20 rounded-full object-cover shadow-sm border border-gray-100" alt="Preview">
                    @elseif (auth()->user()->profile_photo_path)
                        <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" class="w-20 h-20 rounded-full object-cover shadow-sm border border-gray-100" alt="Avatar">
                    @else
                        <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-100 to-blue-50 text-utn-blue flex items-center justify-center text-2xl font-bold shadow-sm border border-gray-100">
                            {{ auth()->user()->initials() }}
                        </div>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <label for="photo" class="btn-secondary cursor-pointer">
                        <i class="fas fa-camera text-xs" aria-hidden="true"></i> Cambiar foto
                    </label>
                    <input type="file" id="photo" wire:model="photo" accept="image/png,image/jpeg,image/webp" class="sr-only">

                    @if ($photo)
                        <button type="button" wire:click="updatePhoto" class="btn-primary">Subir</button>
                    @endif

                    @if (auth()->user()->profile_photo_path)
                        <button type="button" wire:click="removePhoto" class="btn-ghost text-red-500 hover:text-red-700 hover:bg-red-50">Quitar</button>
                    @endif
                </div>
            </div>
            
            @error('photo')
                <div class="mb-4 text-sm text-red-600">{{ $message }}</div>
            @enderror

            <form wire:submit="updateProfileInformation" class="space-y-6">
                <div>
                    <label for="name" class="field-label">Nombre completo</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm" aria-hidden="true"></i>
                        <input id="name" type="text" wire:model="name" class="input-field pl-10" required autofocus autocomplete="name">
                    </div>
                    @error('name') <span class="field-error mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="field-label">Correo electrónico</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm" aria-hidden="true"></i>
                        <input id="email" type="email" wire:model="email" class="input-field pl-10" required autocomplete="email">
                    </div>
                    @error('email') <span class="field-error mt-1">{{ $message }}</span> @enderror

                    @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                        <div class="mt-3">
                            <p class="text-sm text-gray-600">
                                Tu correo electrónico no está verificado.
                                <button type="button" wire:click.prevent="resendVerificationNotification" class="text-utn-blue hover:underline">
                                    Haz clic aquí para reenviar el correo de verificación.
                                </button>
                            </p>

                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 text-sm text-green-600 font-medium">
                                    Se ha enviado un nuevo enlace de verificación a tu correo electrónico.
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="pt-2 flex items-center justify-end gap-4 border-t border-gray-100">
                    <x-action-message class="text-sm text-gray-500" on="profile-updated">
                        <i class="fas fa-check text-green-500 mr-1" aria-hidden="true"></i> Guardado.
                    </x-action-message>
                    <button type="submit" class="btn-primary">
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>
