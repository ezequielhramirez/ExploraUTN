<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public string $password = '';
    public bool $confirmingUserDeletion = false;

    public function confirmUserDeletion(): void
    {
        $this->confirmingUserDeletion = true;
    }

    public function closeModal(): void
    {
        $this->confirmingUserDeletion = false;
        $this->reset('password');
    }

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="mt-10">
    <div class="card p-6 md:p-8 border-red-200">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-gray-900">Eliminar cuenta</h2>
            <p class="mt-1 text-sm text-gray-500">Elimina tu cuenta y todos sus datos de forma permanente</p>
        </div>

        <div>
            <button type="button" wire:click="confirmUserDeletion" class="btn-danger">
                Eliminar cuenta
            </button>
        </div>

        {{-- Modal de confirmación (usando Alpine para el backdrop) --}}
        @if ($confirmingUserDeletion)
            <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    
                    {{-- Fondo oscuro --}}
                    <div class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="closeModal"></div>

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    {{-- Contenido del modal --}}
                    <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
                        <form wire:submit="deleteUser">
                            <div class="bg-white px-6 pt-6 pb-6">
                                <h3 class="text-xl leading-6 font-bold text-gray-900 mb-2" id="modal-title">
                                    ¿Estás seguro de que quieres eliminar tu cuenta?
                                </h3>
                                <p class="text-sm text-gray-500 mb-6">
                                    Una vez que tu cuenta sea eliminada, todos tus recursos y datos serán borrados permanentemente. Por favor, introduce tu contraseña para confirmar que deseas eliminar tu cuenta.
                                </p>

                                <div>
                                    <label for="password_delete" class="field-label">Contraseña</label>
                                    <div class="relative">
                                        <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm" aria-hidden="true"></i>
                                        <input id="password_delete" type="password" wire:model="password" class="input-field pl-10" required autofocus placeholder="Tu contraseña">
                                    </div>
                                    @error('password') <span class="field-error mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="bg-gray-50/80 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-gray-100">
                                <button type="button" wire:click="closeModal" class="btn-secondary w-full sm:w-auto">
                                    Cancelar
                                </button>
                                <button type="submit" class="btn-danger w-full sm:w-auto">
                                    Sí, eliminar cuenta
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
