<div>
    {{-- Encabezado de página --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="page-title">Gestión de Talleres</h2>
            <p class="page-subtitle">Crear, editar y administrar los talleres extracurriculares</p>
        </div>
        <button wire:click="create" class="btn-primary shrink-0">
            <i class="fas fa-plus text-xs" aria-hidden="true"></i> Nuevo Taller
        </button>
    </div>

    {{-- Mensajes --}}
    @if(session('mensaje'))
        <div class="alert-success">
            <i class="fas fa-check-circle shrink-0" aria-hidden="true"></i>
            <span>{{ session('mensaje') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            <i class="fas fa-exclamation-circle shrink-0" aria-hidden="true"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Card contenedora --}}
    <div class="table-wrapper">

        {{-- Barra de búsqueda --}}
        <div class="table-toolbar">
            <div class="relative max-w-xs">
                <label for="search-talleres" class="sr-only">Buscar talleres</label>
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs" aria-hidden="true"></i>
                <input type="search"
                       id="search-talleres"
                       wire:model.live="search"
                       placeholder="Buscar talleres..."
                       class="input-field pl-9 py-2">
            </div>
        </div>

        {{-- Tabla --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead>
                    <tr class="table-header-row">
                        <th scope="col" class="table-header-cell">Taller</th>
                        <th scope="col" class="table-header-cell">Profesor</th>
                        <th scope="col" class="table-header-cell">Categoría</th>
                        <th scope="col" class="table-header-cell">Cupo</th>
                        <th scope="col" class="table-header-cell">Horario</th>
                        <th scope="col" class="table-header-cell">Estado</th>
                        <th scope="col" class="table-header-cell text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($talleres as $taller)
                    <tr class="table-body-row">
                        <td class="table-cell">
                            <div class="table-cell-primary">{{ $taller->nombre }}</div>
                            <div class="table-cell-secondary">{{ Str::limit($taller->descripcion, 55) }}</div>
                        </td>
                        <td class="table-cell text-gray-600">
                            {{ $taller->profesor?->name ?? '—' }}
                        </td>
                        <td class="table-cell">
                            <span class="badge-info">{{ $taller->categoria }}</span>
                        </td>
                        <td class="table-cell">
                            <span class="text-sm font-semibold text-gray-700">{{ $taller->inscripciones_count ?? 0 }}</span>
                            <span class="text-xs text-gray-400">/ {{ $taller->cupo_maximo }}</span>
                        </td>
                        <td class="table-cell text-gray-600">{{ $taller->horario }}</td>
                        <td class="table-cell">
                            <span class="{{ $taller->activo ? 'badge-success' : 'badge-neutral' }}">
                                {{ $taller->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="table-cell text-right">
                            <div class="inline-flex items-center gap-1">
                                <button wire:click="edit({{ $taller->id }})"
                                        class="btn-row-action text-utn-blue-vivid hover:bg-blue-50">
                                    <i class="fas fa-pen-to-square text-xs" aria-hidden="true"></i>
                                    <span class="hidden sm:inline">Editar</span>
                                </button>
                                <button wire:click="confirmDelete({{ $taller->id }})"
                                        class="btn-row-action text-red-500 hover:bg-red-50">
                                    <i class="fas fa-trash text-xs" aria-hidden="true"></i>
                                    <span class="hidden sm:inline">Eliminar</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-16">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-chalkboard text-2xl" aria-hidden="true"></i>
                                </div>
                                <p class="empty-state-title">No se encontraron talleres</p>
                                <p class="empty-state-description">Intentá con otro término o creá un nuevo taller</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        @if ($talleres->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $talleres->links() }}
            </div>
        @endif

    </div>

    {{-- Modal Crear / Editar --}}
    <x-modal :show="$showModal" :title="$editMode ? 'Editar Taller' : 'Nuevo Taller'" close-action="closeModal" labelled-by="taller-modal-title" max-width="lg">
        <form wire:submit.prevent="save" class="space-y-4 p-6">
            <x-field label="Nombre" name="nombre" id="taller-nombre" :required="true">
                <input type="text" id="taller-nombre" wire:model.defer="nombre" class="input-field">
            </x-field>

            @if (auth()->user()->esAdmin())
                <x-field label="Profesor a cargo" name="profesorId" id="taller-profesor">
                    <select id="taller-profesor" wire:model.defer="profesorId" class="input-field">
                        <option value="">Sin asignar</option>
                        @foreach ($profesores as $profesor)
                            <option value="{{ $profesor->id }}">{{ $profesor->name }}</option>
                        @endforeach
                    </select>
                </x-field>
            @endif

            <x-field label="Descripción" name="descripcion" id="taller-descripcion" :required="true">
                <textarea id="taller-descripcion" wire:model.defer="descripcion" rows="3" class="input-field"></textarea>
            </x-field>

            <x-field label="Categoría" name="categoria" id="taller-categoria" :required="true">
                <select id="taller-categoria" wire:model.defer="categoria" class="input-field">
                    <option value="">Seleccionar categoría...</option>
                    <option value="Tecnología">Tecnología</option>
                    <option value="Programación">Programación</option>
                    <option value="Arte">Arte</option>
                    <option value="Negocios">Negocios</option>
                    <option value="Idiomas">Idiomas</option>
                    <option value="Medio Ambiente">Medio Ambiente</option>
                    <option value="Deportes">Deportes</option>
                    <option value="Música">Música</option>
                </select>
            </x-field>

            <div class="grid grid-cols-2 gap-4">
                <x-field label="Fecha Inicio" name="fecha_inicio" id="taller-fecha-inicio" :required="true">
                    <input type="date" id="taller-fecha-inicio" wire:model.defer="fecha_inicio" class="input-field">
                </x-field>
                <x-field label="Fecha Fin" name="fecha_fin" id="taller-fecha-fin" :required="true">
                    <input type="date" id="taller-fecha-fin" wire:model.defer="fecha_fin" class="input-field">
                </x-field>
            </div>

            <x-field label="Horario" name="horario" id="taller-horario" :required="true">
                <input type="text" id="taller-horario" wire:model.defer="horario"
                       placeholder="Ej: Lunes y Miércoles 14:00-16:00"
                       class="input-field">
            </x-field>

            <x-field label="Ubicación" name="ubicacion" id="taller-ubicacion" :required="true">
                <input type="text" id="taller-ubicacion" wire:model.defer="ubicacion" class="input-field">
            </x-field>

            <x-field label="Cupo Máximo" name="cupo_maximo" id="taller-cupo-maximo" :required="true">
                <input type="number" id="taller-cupo-maximo" wire:model.defer="cupo_maximo" min="1" class="input-field">
            </x-field>

            <label class="flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" wire:model.defer="activo" class="checkbox-field">
                <span class="text-sm font-medium text-gray-700">Taller activo</span>
            </label>

            <div class="flex justify-end gap-2.5 pt-4 border-t border-gray-100">
                <button type="button" wire:click="closeModal" class="btn-secondary">Cancelar</button>
                <button type="submit" class="btn-primary">
                    {{ $editMode ? 'Guardar cambios' : 'Crear taller' }}
                </button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Confirmar Eliminación --}}
    @if($showDeleteModal)
    <div class="fixed inset-0 bg-gray-950/50 backdrop-blur-sm z-50 flex items-center justify-center px-4 animate-fade-in">
        <div role="dialog" aria-modal="true" aria-labelledby="taller-delete-title"
             class="w-full max-w-sm bg-white rounded-2xl
                    shadow-[0_24px_48px_-12px_rgba(0,0,0,0.18),0_0_0_1px_rgba(0,0,0,0.05)]
                    p-6 animate-scale-in">
            <div class="text-center">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-red-50 text-red-500 flex items-center justify-center" aria-hidden="true">
                    <i class="fas fa-triangle-exclamation text-xl"></i>
                </div>
                <h3 id="taller-delete-title" class="text-base font-bold text-gray-900 mb-1">¿Eliminar taller?</h3>
                <p class="text-sm text-gray-500">Esta acción no se puede deshacer. Se eliminarán también las inscripciones asociadas.</p>
                <div class="flex justify-center gap-3 mt-6">
                    <button wire:click="cancelDelete" class="btn-secondary">Cancelar</button>
                    <button wire:click="delete" class="btn-danger">Eliminar</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
