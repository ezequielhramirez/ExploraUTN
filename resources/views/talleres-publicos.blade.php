@extends('layouts.app')

@section('title', 'Talleres Disponibles - ExploraUTN')

@section('content')
{{-- Header --}}
<div class="bg-white border-b border-gray-100 py-14">
    <div class="page-container text-center">
        <span class="inline-flex items-center gap-1.5 badge-success mb-5">
            <span class="sr-only">Información:</span> Todos los talleres son completamente gratuitos
        </span>
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 mb-3">Talleres Disponibles</h1>
        <p class="text-lg text-gray-500 max-w-xl mx-auto">
            Descubrí los talleres extracurriculares de la UTN Facultad Regional Formosa
        </p>
    </div>
</div>

<div class="page-container py-10">
    <!-- Mensajes de éxito y error -->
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

    <!-- Filtros -->
    <nav class="mb-10" aria-label="Filtrar talleres por categoría">
        <div class="flex flex-wrap gap-2.5 justify-center">
            <a href="{{ route('talleres.publicos') }}"
               class="{{ $categoria ? 'pill-filter-inactive' : 'pill-filter-active' }}">
                Todos
            </a>
            @foreach ($categorias as $cat)
                <a href="{{ route('talleres.publicos', ['categoria' => $cat]) }}"
                   class="{{ $categoria === $cat ? 'pill-filter-active' : 'pill-filter-inactive' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </nav>

    <!-- Lista de Talleres -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($talleres as $taller)
            @php
                $confirmadas = $taller->inscripciones->where('estado', 'confirmada')->count();
                $cupoPercent = $taller->cupo_maximo > 0 ? min(100, round(($confirmadas / $taller->cupo_maximo) * 100)) : 0;
                $cupoColor = $cupoPercent >= 90 ? 'bg-red-500' : ($cupoPercent >= 60 ? 'bg-amber-500' : 'bg-emerald-500');
            @endphp
            <article class="card card-hover overflow-hidden flex flex-col animate-fade-in-up" data-animate>
                <div class="p-6 flex flex-col flex-1">
                    <div class="flex items-center justify-between mb-4">
                        <span class="badge-info">{{ $taller->categoria }}</span>
                        <span class="badge-success">Gratuito</span>
                    </div>

                    <h2 class="text-lg font-bold text-gray-900 mb-2">{{ $taller->nombre }}</h2>
                    <details class="mb-4 text-sm text-gray-500 leading-relaxed">
                        <summary class="cursor-pointer list-none">
                            {{ Str::limit($taller->descripcion, 100) }}
                            @if (strlen($taller->descripcion) > 100)
                                <span class="text-utn-blue-vivid font-medium hover:underline">Ver más</span>
                            @endif
                        </summary>
                        @if (strlen($taller->descripcion) > 100)
                            <p class="mt-2">{{ $taller->descripcion }}</p>
                        @endif
                    </details>

                    <div class="space-y-2 mb-5 text-sm text-gray-500">
                        <div class="flex items-center gap-2.5">
                            <i class="fas fa-calendar w-4 text-gray-400 text-xs" aria-hidden="true"></i>
                            {{ $taller->fecha_inicio->format('d/m/Y') }} -
                            {{ $taller->fecha_fin->format('d/m/Y') }}
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fas fa-clock w-4 text-gray-400 text-xs" aria-hidden="true"></i>
                            {{ $taller->horario }}
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fas fa-map-marker-alt w-4 text-gray-400 text-xs" aria-hidden="true"></i>
                            {{ $taller->ubicacion }}
                        </div>
                    </div>

                    {{-- Barra de cupo --}}
                    <div class="mb-5">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="text-gray-500 font-medium">
                                <i class="fas fa-users mr-1 text-gray-400" aria-hidden="true"></i>
                                {{ $confirmadas }} / {{ $taller->cupo_maximo }} inscripciones
                            </span>
                            <span class="font-semibold {{ $cupoPercent >= 90 ? 'text-red-600' : ($cupoPercent >= 60 ? 'text-amber-600' : 'text-emerald-600') }}">
                                {{ $cupoPercent }}%
                            </span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill {{ $cupoColor }}" style="width: {{ $cupoPercent }}%"></div>
                        </div>
                    </div>

                    <div class="mt-auto pt-4 border-t border-gray-100">
                        @auth
                            @if($taller->inscripciones->where('user_id', auth()->id())->where('estado', 'confirmada')->count() > 0)
                                <span class="badge-success">
                                    <i class="fas fa-check" aria-hidden="true"></i> Inscrito
                                </span>
                            @elseif($confirmadas >= $taller->cupo_maximo)
                                <span class="badge-danger">Sin cupo</span>
                            @else
                                <form method="POST" action="{{ route('inscribirme', $taller->id) }}">
                                    @csrf
                                    <button type="submit" class="btn-primary w-full">
                                        Inscribirme
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-primary w-full">
                                Iniciar Sesión para Inscribirme
                            </a>
                        @endauth
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full empty-state py-20">
                <div class="empty-state-icon">
                    <i class="fas fa-search text-2xl" aria-hidden="true"></i>
                </div>
                <h2 class="empty-state-title text-base">No hay talleres disponibles</h2>
                <p class="empty-state-description">Pronto tendremos más talleres. ¡Volvé a consultar!</p>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    <div class="mt-12">
        {{ $talleres->links() }}
    </div>
</div>
@endsection
