<div>
    {{-- Encabezado de página --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="page-title">
                @if(Auth::user()->role === 'admin') Gestión de Inscripciones
                @else Mis Inscripciones
                @endif
            </h2>
            <p class="page-subtitle">
                @if(Auth::user()->role === 'admin') Administrá las inscripciones de todos los estudiantes
                @else Gestioná tus inscripciones a talleres extracurriculares
                @endif
            </p>
        </div>

        @if(Auth::user()->role === 'estudiante')
            <a href="{{ route('talleres.publicos') }}" class="btn-primary shrink-0">
                <i class="fas fa-plus text-xs" aria-hidden="true"></i> Inscribirse a Taller
            </a>
        @endif

        @if(Auth::user()->role === 'admin')
            <button wire:click="mostrarFormulario" class="btn-primary shrink-0">
                <i class="fas fa-plus text-xs" aria-hidden="true"></i> Nueva Inscripción
            </button>
        @endif
    </div>

    {{-- Mensajes --}}
    @if(session()->has('mensaje'))
        <div class="alert-success">
            <i class="fas fa-check-circle shrink-0" aria-hidden="true"></i>
            <span>{{ session('mensaje') }}</span>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="alert-error">
            <i class="fas fa-exclamation-circle shrink-0" aria-hidden="true"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Modal crear / editar (admin) --}}
    @if(Auth::user()->role === 'admin')
        <x-modal :show="$mostrarFormulario"
                 :title="$inscripcionId ? 'Editar Inscripción' : 'Nueva Inscripción'"
                 close-action="cancelar"
                 labelled-by="inscripcion-modal-title">
            <form wire:submit="guardar" class="space-y-4 p-6">
                @if(!$inscripcionId)
                    <x-field label="Estudiante" name="userId" id="user_id" :required="true">
                        <select wire:model="userId" id="user_id" class="input-field">
                            <option value="">Seleccionar estudiante</option>
                            @foreach($estudiantes as $estudiante)
                                <option value="{{ $estudiante->id }}">{{ $estudiante->name }}</option>
                            @endforeach
                        </select>
                    </x-field>

                    <x-field label="Taller" name="tallerId" id="taller_id" :required="true">
                        <select wire:model="tallerId" id="taller_id" class="input-field">
                            <option value="">Seleccionar taller</option>
                            @foreach($talleres as $taller)
                                <option value="{{ $taller->id }}">{{ $taller->nombre }}</option>
                            @endforeach
                        </select>
                    </x-field>
                @endif

                <x-field label="Fecha de Inscripción" name="fechaInscripcion" id="fecha_inscripcion" :required="true">
                    <input wire:model="fechaInscripcion" type="date" id="fecha_inscripcion" class="input-field">
                </x-field>

                <x-field label="Estado" name="estado" id="estado" :required="true">
                    <select wire:model="estado" id="estado" class="input-field">
                        <option value="confirmada">Confirmada</option>
                        <option value="cancelada">Cancelada</option>
                        <option value="pendiente">Pendiente</option>
                    </select>
                </x-field>

                <div class="flex justify-end gap-2.5 pt-4 border-t border-gray-100">
                    <button type="button" wire:click="cancelar" class="btn-secondary">Cancelar</button>
                    <button type="submit" class="btn-primary">
                        {{ $inscripcionId ? 'Guardar cambios' : 'Crear inscripción' }}
                    </button>
                </div>
            </form>
        </x-modal>
    @endif

    {{-- Card contenedora --}}
    <div class="table-wrapper">

        {{-- Barra de filtros --}}
        <div class="table-toolbar">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1 max-w-xs">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs" aria-hidden="true"></i>
                    <input wire:model.live="search"
                           placeholder="{{ Auth::user()->role === 'admin' ? 'Buscar por estudiante o taller...' : 'Buscar por taller...' }}"
                           class="input-field pl-9 py-2">
                </div>
                <select wire:model.live="filtroEstado" class="input-field max-w-[180px] py-2">
                    <option value="">Todos los estados</option>
                    <option value="confirmada">Confirmadas</option>
                    <option value="pendiente">Pendientes</option>
                    <option value="cancelada">Canceladas</option>
                </select>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead>
                    <tr class="table-header-row">
                        @if(!Auth::user()->esEstudiante())
                            <th scope="col" class="table-header-cell">Estudiante</th>
                        @endif
                        <th scope="col" class="table-header-cell">Taller</th>
                        <th scope="col" class="table-header-cell">Fecha</th>
                        <th scope="col" class="table-header-cell">Estado</th>
                        <th scope="col" class="table-header-cell text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($inscripciones as $inscripcion)
                        <tr class="table-body-row">
                            @if(!Auth::user()->esEstudiante())
                                <td class="table-cell">
                                    <div class="flex items-center gap-3">
                                        <div class="avatar avatar-sm bg-gradient-to-br from-blue-100 to-blue-50 text-utn-blue font-bold"
                                             aria-hidden="true">
                                            {{ substr($inscripcion->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="table-cell-primary">{{ $inscripcion->user->name }}</div>
                                            <div class="table-cell-secondary">{{ $inscripcion->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                            @endif
                            <td class="table-cell">
                                <div class="table-cell-primary">{{ $inscripcion->taller->nombre }}</div>
                                <span class="badge-info text-[10px] mt-1">{{ $inscripcion->taller->categoria }}</span>
                            </td>
                            <td class="table-cell text-gray-600">
                                {{ $inscripcion->fecha_inscripcion->format('d/m/Y') }}
                            </td>
                            <td class="table-cell">
                                <span class="
                                    @if($inscripcion->estado === 'confirmada') badge-success
                                    @elseif($inscripcion->estado === 'cancelada') badge-danger
                                    @else badge-warning @endif">
                                    {{ ucfirst($inscripcion->estado) }}
                                </span>
                            </td>
                            <td class="table-cell text-right">
                                @if(Auth::user()->role === 'estudiante')
                                    <div class="inline-flex items-center gap-1">
                                        @if($inscripcion->estado === 'confirmada')
                                            <button wire:click="darseDeBaja({{ $inscripcion->id }})"
                                                    wire:confirm="¿Estás seguro de que querés darte de baja de este taller?"
                                                    class="btn-row-action text-red-500 hover:bg-red-50">
                                                <i class="fas fa-user-minus text-xs" aria-hidden="true"></i>
                                                <span class="hidden sm:inline">Darme de baja</span>
                                            </button>
                                        @endif
                                        <button wire:click="generarComprobante({{ $inscripcion->id }})"
                                                class="btn-row-action text-emerald-600 hover:bg-emerald-50">
                                            <i class="fas fa-file-pdf text-xs" aria-hidden="true"></i>
                                            <span class="hidden sm:inline">Comprobante</span>
                                        </button>
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-1">
                                        <button wire:click="editar({{ $inscripcion->id }})"
                                                class="btn-row-action text-utn-blue-vivid hover:bg-blue-50">
                                            <i class="fas fa-pen-to-square text-xs" aria-hidden="true"></i>
                                            <span class="hidden sm:inline">Editar</span>
                                        </button>
                                        <button wire:click="eliminar({{ $inscripcion->id }})"
                                                wire:confirm="¿Estás seguro de que querés eliminar esta inscripción?"
                                                class="btn-row-action text-red-500 hover:bg-red-50">
                                            <i class="fas fa-trash text-xs" aria-hidden="true"></i>
                                            <span class="hidden sm:inline">Eliminar</span>
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role === 'admin' ? '5' : '4' }}" class="px-5 py-16">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-clipboard-list text-2xl" aria-hidden="true"></i>
                                    </div>
                                    @if(Auth::user()->role === 'admin')
                                        <p class="empty-state-title">No hay inscripciones registradas</p>
                                        <p class="empty-state-description">Creá la primera inscripción con el botón de arriba</p>
                                    @else
                                        <p class="empty-state-title">Aún no tenés inscripciones</p>
                                        <p class="empty-state-description mb-4">Explorá los talleres disponibles y encontrá uno que te interese</p>
                                        <a href="{{ route('talleres.publicos') }}" class="btn-primary">
                                            <i class="fas fa-compass text-xs" aria-hidden="true"></i> Explorar Talleres
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        @if($inscripciones->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $inscripciones->links() }}
            </div>
        @endif

    </div>
</div>
