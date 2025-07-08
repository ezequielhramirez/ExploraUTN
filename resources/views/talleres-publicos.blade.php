@extends('layouts.app')

@section('title', 'Talleres Disponibles - ExploraUTN')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Talleres Disponibles</h1>
        <p class="text-xl text-gray-600">
            Descubre todos nuestros talleres extracurriculares
        </p>
        <div class="bg-green-100 text-green-800 px-6 py-3 rounded-full text-lg font-semibold mt-4 inline-block">
            ✨ Todos los talleres son completamente GRATUITOS ✨
        </div>
    </div>

    <!-- Mensajes de éxito y error -->
    @if(session('mensaje'))
        <div class="mb-8 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            <span class="block sm:inline">{{ session('mensaje') }}</span>
        </div>
    @endif
    
    @if(session('error'))
        <div class="mb-8 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Filtros -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-4 justify-center">
            <button class="px-6 py-2 text-white rounded-lg transition hover:opacity-90" style="background: linear-gradient(to right, #1e3a8a, #cc0027);">
                Todos
            </button>
            <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Tecnología
            </button>
            <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Arte y Diseño
            </button>
            <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Música
            </button>
            <button class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Deportes
            </button>
        </div>
    </div>

    <!-- Lista de Talleres -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($talleres as $taller)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                            {{ $taller->categoria }}
                        </span>
                        <span class="text-green-600 font-semibold">
                            GRATUITO
                        </span>
                    </div>
                    
                    <h3 class="text-xl font-semibold mb-2">{{ $taller->nombre }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($taller->descripcion, 100) }}</p>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-calendar mr-2"></i>
                            {{ \Carbon\Carbon::parse($taller->fecha_inicio)->format('d/m/Y') }} -
                            {{ \Carbon\Carbon::parse($taller->fecha_fin)->format('d/m/Y') }}
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-clock mr-2"></i>
                            {{ $taller->horario }}
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            {{ $taller->ubicacion }}
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-users mr-2"></i>
                            {{ $taller->inscripciones->where('estado', 'confirmada')->count() }} / {{ $taller->cupo_maximo }} inscripciones
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        @auth
                            @if($taller->inscripciones->where('user_id', auth()->id())->where('estado', 'confirmada')->count() > 0)
                                <span class="bg-green-100 text-green-800 px-4 py-2 rounded-lg text-sm font-semibold">
                                    ✓ Inscrito
                                </span>
                            @elseif($taller->inscripciones->where('estado', 'confirmada')->count() >= $taller->cupo_maximo)
                                <span class="bg-red-100 text-red-800 px-4 py-2 rounded-lg text-sm font-semibold">
                                    Sin cupo
                                </span>
                            @else
                                <form method="POST" action="{{ route('inscribirme', $taller->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-white px-4 py-2 rounded-lg transition hover:opacity-90" style="background: linear-gradient(to right, #1e3a8a, #cc0027);">
                                        Inscribirme
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="text-white px-4 py-2 rounded-lg transition hover:opacity-90 inline-block" style="background: linear-gradient(to right, #1e3a8a, #cc0027);">
                                Iniciar Sesión
                            </a>
                        @endauth
                        
                        <button class="text-blue-600 hover:text-blue-800 transition">
                            Ver más
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-400 text-6xl mb-4">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">
                    No hay talleres disponibles
                </h3>
                <p class="text-gray-500">
                    Pronto tendremos más talleres disponibles
                </p>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    <div class="mt-12">
        {{ $talleres->links() }}
    </div>
</div>
@endsection
