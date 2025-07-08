<div class="p-6 bg-white rounded-lg shadow-lg">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">
            @if(Auth::user()->role === 'admin')
                Gestión de Inscripciones
            @else
                Mis Inscripciones
            @endif
        </h2>
        <p class="text-gray-600">
            @if(Auth::user()->role === 'admin')
                Administra las inscripciones a talleres de todos los estudiantes.
            @else
                Gestiona tus inscripciones a talleres extracurriculares.
            @endif
        </p>
    </div>

    <!-- Filtros y acciones -->
    <div class="mb-6">
        <div class="flex flex-col md:flex-row gap-4 justify-between items-start md:items-center">
            @if(Auth::user()->role === 'estudiante')
                <div class="flex gap-2 w-full md:w-auto">
                    <input wire:model.live="search"
                           placeholder="Buscar por nombre de taller..."
                           class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    
                    <select wire:model.live="filtroEstado"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Todos los estados</option>
                        <option value="confirmada">Confirmadas</option>
                        <option value="cancelada">Canceladas</option>
                        <option value="pendiente">pendientes</option>
                    </select>
                </div>
                
                <div class="flex gap-2">
                    <a href="{{ route('talleres.publicos') }}"
                       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
                        <i class="fas fa-plus mr-2"></i>
                        Inscribirse a Taller
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Mensajes de confirmación y error -->
    @if(session()->has('mensaje'))
        <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-600 mr-2"></i>
                <span class="text-green-800">{{ session('mensaje') }}</span>
            </div>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-600 mr-2"></i>
                <span class="text-red-800">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Modal para crear/editar inscripción (solo admin) -->
    @if(Auth::user()->role === 'admin' && $mostrarFormulario)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ $inscripcionId ? 'Editar Inscripción' : 'Nueva Inscripción' }}
                    </h3>
                    <button type="button" wire:click="cancelar"
                            class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form wire:submit="guardar" class="space-y-4">
                    @if(!$inscripcionId)
                        <!-- Estudiante -->
                        <div>
                            <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Estudiante *
                            </label>
                            <select wire:model="userId" id="user_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">Seleccionar estudiante</option>
                                @foreach($estudiantes as $estudiante)
                                    <option value="{{ $estudiante->id }}">{{ $estudiante->name }}</option>
                                @endforeach
                            </select>
                            @error('userId')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Taller -->
                        <div>
                            <label for="taller_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Taller *
                            </label>
                            <select wire:model="tallerId" id="taller_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">Seleccionar taller</option>
                                @foreach($talleres as $taller)
                                    <option value="{{ $taller->id }}">{{ $taller->nombre }}</option>
                                @endforeach
                            </select>
                            @error('tallerId')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif

                    <!-- Fecha de inscripción -->
                    <div>
                        <label for="fecha_inscripcion" class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de Inscripción *
                        </label>
                        <input wire:model="fechaInscripcion" type="date" id="fecha_inscripcion"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        @error('fechaInscripcion')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Estado -->
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700 mb-2">
                            Estado *
                        </label>
                        <select wire:model="estado" id="estado"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <option value="confirmada">confirmada</option>
                            <option value="cancelada">Cancelada</option>
                            <option value="pendiente">pendiente</option>
                        </select>
                        @error('estado')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" wire:click="cancelar"
                                class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            {{ $inscripcionId ? 'Actualizar' : 'Crear' }} Inscripción
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Botón para crear inscripción (solo admin) -->
    @if(Auth::user()->role === 'admin')
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div class="flex gap-2">
                    <input wire:model.live="search"
                           placeholder="Buscar por estudiante o taller..."
                           class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    
                    <select wire:model.live="filtroEstado"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Todos los estados</option>
                        <option value="confirmada">Confirmadas</option>
                        <option value="cancelada">Canceladas</option>
                        <option value="pendiente">pendientes</option>
                    </select>
                </div>
                
                <button wire:click="mostrarFormulario"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    <i class="fas fa-plus mr-2"></i>
                    Nueva Inscripción
                </button>
            </div>
        </div>
    @endif

    <!-- Tabla de inscripciones -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-50">
                    @if(Auth::user()->role === 'admin')
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                            Estudiante
                        </th>
                    @endif
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Taller
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Fecha Inscripción
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Estado
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($inscripciones as $inscripcion)
                    <tr class="hover:bg-gray-50">
                        @if(Auth::user()->role === 'admin')
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-blue-600"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $inscripcion->user->name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $inscripcion->user->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                        @endif
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $inscripcion->taller->nombre }}
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $inscripcion->taller->categoria }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $inscripcion->fecha_inscripcion->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                @if($inscripcion->estado === 'confirmada') bg-emerald-100 text-emerald-800
                                @elseif($inscripcion->estado === 'cancelada') bg-rose-100 text-rose-800
                                @else bg-sky-100 text-sky-800 @endif">
                                {{ ucfirst($inscripcion->estado) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            @if(Auth::user()->role === 'estudiante')
                                <div class="flex space-x-2">
                                    @if($inscripcion->estado === 'confirmada')
                                        <div class="flex flex-col space-y-1">
                                            <button wire:click="darseDeBaja({{ $inscripcion->id }})"
                                                    wire:confirm="¿Estás seguro de que quieres darte de baja de este taller?"
                                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition-colors text-xs">
                                                <i class="fas fa-user-times mr-1"></i>
                                                Darme de baja
                                            </button>
                                        </div>
                                    @endif
                                    
                                    <div class="flex flex-col space-y-1">
                                        <button wire:click="generarComprobante({{ $inscripcion->id }})"
                                                class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition-colors text-xs">
                                            <i class="fas fa-file-pdf mr-1"></i>
                                            Comprobante
                                        </button>
                                    </div>
                                </div>
                            @else
                                <div class="flex space-x-2">
                                    <button wire:click="editar({{ $inscripcion->id }})"
                                            class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors text-xs">
                                        <i class="fas fa-edit mr-1"></i>
                                        Editar
                                    </button>
                                    
                                    <button wire:click="eliminar({{ $inscripcion->id }})"
                                            onclick="return confirm('¿Estás seguro de que quieres eliminar esta inscripción?')"
                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition-colors text-xs">
                                        <i class="fas fa-trash mr-1"></i>
                                        Eliminar
                                    </button>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::user()->role === 'admin' ? '5' : '4' }}" class="px-6 py-8 text-center text-gray-500">
                            @if(Auth::user()->role === 'admin')
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-clipboard-list text-4xl mb-3 text-gray-300"></i>
                                    <p class="text-lg">No hay inscripciones registradas</p>
                                    <p class="text-sm">Comienza creando una nueva inscripción</p>
                                </div>
                            @else
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-calendar-times text-4xl mb-3 text-gray-300"></i>
                                    <p class="text-lg">No tienes inscripciones</p>
                                    <p class="text-sm">Explora nuestros talleres y encuentra uno que te interese</p>
                                    <div class="mt-4">
                                        <a href="{{ route('talleres.publicos') }}"
                                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-search mr-2"></i>
                                            Explorar Talleres
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    @if($inscripciones->hasPages())
        <div class="mt-6">
            {{ $inscripciones->links() }}
        </div>
    @endif
</div>
