<div>
    {{-- Encabezado de página --}}
    <div class="mb-6">
        <h2 class="page-title">Control de Asistencia</h2>
        <p class="page-subtitle">Seleccioná un taller y una fecha para registrar la asistencia</p>
    </div>

    {{-- Mensaje de éxito --}}
    @if (session()->has('mensaje'))
        <div class="alert-success">
            <i class="fas fa-check-circle shrink-0" aria-hidden="true"></i>
            <span>{{ session('mensaje') }}</span>
        </div>
    @endif

    {{-- Contenedor principal --}}
    <div class="table-wrapper mb-5">
        
        {{-- Selectores (ahora integrados como toolbar) --}}
        <div class="table-toolbar bg-white">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tallerId" class="field-label">Taller</label>
                    <select wire:model.live="tallerId" id="tallerId" class="input-field">
                        <option value="">Seleccionar taller...</option>
                        @foreach ($talleres as $taller)
                            <option value="{{ $taller->id }}">{{ $taller->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="fecha" class="field-label">Fecha</label>
                    <input type="date" wire:model.live="fecha" id="fecha" class="input-field">
                </div>
            </div>
        </div>

        {{-- Contenido de tabla o estados vacíos --}}
        @if ($tallerId && $estudiantes->isNotEmpty())
            <form wire:submit="guardar">
                <div class="px-5 py-3.5 border-b border-gray-100 table-header-row flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-700">
                        <i class="fas fa-users mr-1.5 text-gray-400 text-xs" aria-hidden="true"></i>
                        {{ $estudiantes->count() }} estudiantes inscriptos
                    </p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead>
                            <tr class="table-header-row">
                                <th scope="col" class="table-header-cell">Estudiante</th>
                                <th scope="col" class="table-header-cell w-40">Estado</th>
                                <th scope="col" class="table-header-cell">Observaciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($estudiantes as $estudiante)
                                <tr class="table-body-row">
                                    <td class="table-cell">
                                        <div class="flex items-center gap-3">
                                            <div class="avatar avatar-sm bg-gradient-to-br from-blue-100 to-blue-50 text-utn-blue font-bold"
                                                 aria-hidden="true">
                                                {{ substr($estudiante->name, 0, 1) }}
                                            </div>
                                            <span class="text-sm font-medium text-gray-800">{{ $estudiante->name }}</span>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        <label for="estado-{{ $estudiante->id }}" class="sr-only">Estado de {{ $estudiante->name }}</label>
                                        <select wire:model="estados.{{ $estudiante->id }}"
                                                id="estado-{{ $estudiante->id }}"
                                                class="input-field py-1.5 text-xs">
                                            <option value="presente">Presente</option>
                                            <option value="ausente">Ausente</option>
                                            <option value="tardanza">Tardanza</option>
                                        </select>
                                    </td>
                                    <td class="table-cell">
                                        <label for="obs-{{ $estudiante->id }}" class="sr-only">Observaciones de {{ $estudiante->name }}</label>
                                        <input type="text"
                                               wire:model="observaciones.{{ $estudiante->id }}"
                                               id="obs-{{ $estudiante->id }}"
                                               placeholder="Opcional"
                                               class="input-field py-1.5 text-xs">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-100 flex justify-end">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-floppy-disk text-xs" aria-hidden="true"></i>
                        Guardar asistencia
                    </button>
                </div>
            </form>
        @elseif ($tallerId)
            <div class="px-5 py-16 bg-gray-50/30">
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-users-slash text-2xl" aria-hidden="true"></i>
                    </div>
                    <p class="empty-state-title">Sin estudiantes inscriptos</p>
                    <p class="empty-state-description">Este taller no tiene estudiantes con inscripción confirmada</p>
                </div>
            </div>
        @else
            <div class="px-5 py-16 bg-gray-50/30">
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-clipboard-check text-2xl" aria-hidden="true"></i>
                    </div>
                    <p class="empty-state-title">Seleccioná un taller</p>
                    <p class="empty-state-description">Elegí un taller y una fecha para comenzar a registrar la asistencia</p>
                </div>
            </div>
        @endif
    </div>
</div>
