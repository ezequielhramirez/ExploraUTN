<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gray-50 antialiased font-sans text-gray-900 selection:bg-utn-blue-vivid selection:text-white">
        <div class="min-h-screen flex">

            {{-- ── Panel izquierdo: branding UTN (solo desktop) ────────── --}}
            <div class="hidden lg:flex lg:w-[45%] xl:w-1/2 relative bg-gradient-to-br from-gray-950 via-utn-blue to-blue-900 overflow-hidden">

                {{-- Orbes decorativos animados --}}
                <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                    <div class="absolute -top-40 -right-40 w-[30rem] h-[30rem] rounded-full bg-white/5 blur-3xl animate-pulse-dot" style="animation-duration: 4s;"></div>
                    <div class="absolute bottom-0 -left-20 w-[24rem] h-[24rem] rounded-full bg-utn-red/15 blur-3xl animate-pulse-dot" style="animation-duration: 6s; animation-delay: 1s;"></div>
                    <div class="absolute top-1/2 left-1/3 w-40 h-40 rounded-full bg-blue-400/10 blur-2xl animate-pulse-dot" style="animation-duration: 5s; animation-delay: 2s;"></div>
                    {{-- Grid pattern --}}
                    <div class="absolute inset-0 opacity-[0.03]"
                         style="background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJNMCAwaDQwdjQwSDB6IiBzdHJva2U9IiNmZmYiIHN0cm9rZS1vcGFjaXR5PSIuMyIvPjwvc3ZnPg==');"></div>
                </div>

                <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full animate-fade-in">

                    {{-- Logo --}}
                    <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center gap-3 w-fit hover:opacity-80 transition-opacity">
                        <span class="w-10 h-10 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center font-extrabold text-lg backdrop-blur-sm shadow-sm">
                            U
                        </span>
                        <span class="font-extrabold text-xl tracking-tight">ExploraUTN</span>
                    </a>

                    {{-- Tagline central --}}
                    <div class="max-w-md animate-fade-in-up stagger-1">
                        <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 backdrop-blur-sm px-3 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider mb-6">
                            Acceso Estudiantes
                        </span>
                        <h2 class="text-3xl xl:text-4xl font-extrabold leading-[1.15] mb-5 tracking-tight">
                            Descubrí nuevas habilidades en la UTN Formosa
                        </h2>
                        <p class="text-blue-200 text-lg leading-relaxed mb-8">
                            Inscribite de forma fácil y rápida a talleres extracurriculares totalmente gratuitos.
                        </p>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                                <div class="text-3xl font-extrabold mb-1">100%</div>
                                <div class="text-blue-200/80 text-sm font-medium">Gratuitos</div>
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-2xl p-5 backdrop-blur-sm">
                                <div class="text-3xl font-extrabold mb-1">UTN</div>
                                <div class="text-blue-200/80 text-sm font-medium">FRF</div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer del panel --}}
                    <p class="text-blue-200/50 text-sm font-medium animate-fade-in-up stagger-2">
                        &copy; {{ now()->year }} ExploraUTN &mdash; Creado con <i class="fas fa-heart text-utn-red-soft text-xs mx-0.5"></i> en Formosa
                    </p>

                </div>
            </div>

            {{-- ── Panel derecho: formulario ────────────────────────────── --}}
            <div class="flex-1 flex flex-col items-center justify-center p-6 md:p-10 lg:p-14 relative">

                {{-- Contenedor del formulario con animaciones --}}
                <div class="w-full max-w-md animate-fade-in-up">

                    {{-- Logo solo en móvil --}}
                    <div class="lg:hidden flex justify-center mb-10">
                        <a href="{{ route('home') }}" wire:navigate class="inline-flex flex-col items-center gap-3">
                            <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-utn-blue to-blue-800 text-white text-xl font-extrabold flex items-center justify-center shadow-md">U</span>
                            <span class="font-extrabold text-gray-900 text-xl tracking-tight">ExploraUTN</span>
                        </a>
                    </div>

                    {{-- Card del formulario --}}
                    <div class="card p-8 sm:p-10 shadow-lg shadow-gray-200/50">
                        {{ $slot }}
                    </div>

                    {{-- Link al sitio público --}}
                    <div class="mt-8 flex justify-center">
                        <a href="{{ route('home') }}" wire:navigate
                           class="inline-flex items-center justify-center gap-2 w-10 h-10 rounded-full bg-white border border-gray-200 text-gray-400 hover:text-gray-900 hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 shadow-sm"
                           aria-label="Volver al inicio" title="Volver al inicio">
                            <i class="fas fa-arrow-left text-sm" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </body>
</html>
