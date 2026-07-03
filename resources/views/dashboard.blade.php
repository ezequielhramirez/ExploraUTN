@extends('layouts.dashboard')

@section('title', 'Dashboard - ExploraUTN')
@section('breadcrumb', 'Dashboard')

@section('content')

{{-- Mensajes de sesión --}}
@if (session('mensaje'))
    <div class="alert-success">
        <i class="fas fa-check-circle shrink-0" aria-hidden="true"></i>
        <span>{{ session('mensaje') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="alert-error">
        <i class="fas fa-exclamation-circle shrink-0" aria-hidden="true"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

{{-- Saludo --}}
<div class="mb-8">
    <p class="section-eyebrow mb-1">Panel de Control</p>
    <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">
        @php
            $hora = now()->hour;
            $saludo = $hora < 12 ? 'Buenos días' : ($hora < 18 ? 'Buenas tardes' : 'Buenas noches');
        @endphp
        {{ $saludo }}, {{ auth()->user()->name }}
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        @if (auth()->user()->esAdmin()) Tenés acceso completo de administrador
        @elseif (auth()->user()->esProfesor()) Gestioná tus talleres y estudiantes
        @else Aquí podés ver y gestionar tus inscripciones
        @endif
    </p>
</div>

@if (auth()->user()->esAdmin())
    {{-- ── Estadísticas Admin ─────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <x-stat-card color="blue" label="Total Talleres" :value="$stats['total_talleres']">
            <x-slot:icon>
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card color="green" label="Total Inscripciones" :value="$stats['total_inscripciones']">
            <x-slot:icon>
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card color="purple" label="Total Estudiantes" :value="$stats['total_estudiantes']">
            <x-slot:icon>
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    {{-- Acciones rápidas Admin --}}
    <div class="card p-6">
        <h3 class="text-[11px] font-bold uppercase tracking-[0.12em] text-gray-400 mb-4">Acciones Rápidas</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <x-quick-action :href="route('talleres.crud')" color="blue" title="Gestionar Talleres" description="Crear, editar y eliminar talleres">
                <x-slot:icon><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></x-slot:icon>
            </x-quick-action>
            <x-quick-action :href="route('inscripciones.crud')" color="green" title="Inscripciones" description="Administrar inscripciones de estudiantes">
                <x-slot:icon><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></x-slot:icon>
            </x-quick-action>
            <x-quick-action :href="route('asistencia.crud')" color="purple" title="Control de Asistencia" description="Registrar asistencia por taller y fecha">
                <x-slot:icon><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></x-slot:icon>
            </x-quick-action>
        </div>
    </div>

@elseif (auth()->user()->esProfesor())
    {{-- ── Estadísticas Profesor ───────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
        <x-stat-card color="blue" label="Mis Talleres" :value="$stats['mis_talleres']">
            <x-slot:icon>
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card color="purple" label="Mis Estudiantes" :value="$stats['mis_estudiantes']">
            <x-slot:icon>
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="card p-6">
        <h3 class="text-[11px] font-bold uppercase tracking-[0.12em] text-gray-400 mb-4">Acciones Rápidas</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-quick-action :href="route('talleres.crud')" color="blue" title="Mis Talleres" description="Crear y editar los talleres que dictás">
                <x-slot:icon><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></x-slot:icon>
            </x-quick-action>
            <x-quick-action :href="route('asistencia.crud')" color="purple" title="Control de Asistencia" description="Registrar asistencia de tus talleres">
                <x-slot:icon><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></x-slot:icon>
            </x-quick-action>
        </div>
    </div>

@else
    {{-- ── Estadísticas Estudiante ─────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
        <x-stat-card color="blue" label="Mis Inscripciones" :value="$stats['mis_inscripciones']">
            <x-slot:icon>
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card color="green" label="Talleres Disponibles" :value="$stats['talleres_disponibles']">
            <x-slot:icon>
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="card p-6">
        <h3 class="text-[11px] font-bold uppercase tracking-[0.12em] text-gray-400 mb-4">Acciones Rápidas</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-quick-action :href="route('talleres.publicos')" color="blue" title="Explorar Talleres" description="Descubrí todos los talleres disponibles">
                <x-slot:icon><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></x-slot:icon>
            </x-quick-action>
            <x-quick-action :href="route('inscripciones.crud')" color="green" title="Mis Inscripciones" description="Ver y gestionar tus inscripciones">
                <x-slot:icon><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></x-slot:icon>
            </x-quick-action>
        </div>
    </div>
@endif

@endsection
