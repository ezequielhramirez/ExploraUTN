@extends('layouts.app')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────── --}}
<section class="relative overflow-hidden text-white py-28 md:py-36 bg-gradient-to-br from-gray-950 via-utn-blue to-blue-800">
    {{-- Orbes decorativos --}}
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute -top-40 -right-40 w-[30rem] h-[30rem] rounded-full bg-utn-blue-vivid/20 blur-[100px]"></div>
        <div class="absolute bottom-0 left-1/4 w-[24rem] h-[24rem] rounded-full bg-utn-red/15 blur-[80px]"></div>
        <div class="absolute top-1/2 right-1/3 w-40 h-40 rounded-full bg-sky-400/10 blur-[60px]"></div>
        {{-- Grid pattern --}}
        <div class="absolute inset-0 opacity-[0.03]"
             style="background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJNMCAwaDQwdjQwSDB6IiBzdHJva2U9IiNmZmYiIHN0cm9rZS1vcGFjaXR5PSIuMyIvPjwvc3ZnPg==');"></div>
    </div>

    <div class="relative page-container text-center">
        <div class="max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 backdrop-blur-sm
                         px-4 py-2 rounded-full text-sm font-medium mb-8 animate-fade-in-up">
                <i class="fas fa-star text-amber-300 text-xs" aria-hidden="true"></i>
                Talleres extracurriculares &middot; 100% gratuitos
            </span>

            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-6 leading-[1.05] animate-fade-in-up stagger-1">
                Explora<span class="bg-gradient-to-r from-sky-300 to-blue-200 bg-clip-text text-transparent">UTN</span>
            </h1>

            <p class="text-xl md:text-2xl text-blue-200/90 mb-12 leading-relaxed animate-fade-in-up stagger-2">
                Descubrí y participá en talleres extracurriculares de la<br class="hidden md:block">
                UTN Facultad Regional Formosa
            </p>

            <div class="flex flex-wrap justify-center gap-4 animate-fade-in-up stagger-3">
                <a href="{{ route('talleres.publicos') }}"
                   class="btn-base btn-lg bg-white text-utn-blue font-bold
                          shadow-[0_4px_14px_rgba(0,0,0,0.15)] hover:shadow-[0_8px_25px_rgba(0,0,0,0.2)]
                          hover:-translate-y-0.5">
                    Ver Talleres Disponibles
                    <i class="fas fa-arrow-right text-sm" aria-hidden="true"></i>
                </a>
                @guest
                    <a href="{{ route('login') }}"
                       class="btn-base btn-lg bg-white/10 border border-white/20 text-white
                              hover:bg-white/20 backdrop-blur-sm">
                        Iniciar Sesión
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                       class="btn-base btn-lg bg-white/10 border border-white/20 text-white
                              hover:bg-white/20 backdrop-blur-sm">
                        Ir al Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>

{{-- ── Estadísticas ─────────────────────────────────────────────────── --}}
<section class="py-16 bg-white border-b border-gray-100">
    <div class="page-container">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">

            <div class="text-center group" data-animate>
                <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-blue-50 text-utn-blue flex items-center justify-center
                            shadow-sm group-hover:scale-110 group-hover:bg-utn-blue group-hover:text-white
                            transition-all duration-300" aria-hidden="true">
                    <i class="fas fa-chalkboard text-xl"></i>
                </div>
                <div class="text-4xl font-extrabold text-gray-900 mb-1 tabular-nums" data-counter="{{ $stats['talleres_activos'] }}">
                    {{ $stats['talleres_activos'] }}
                </div>
                <div class="text-sm font-medium text-gray-500">Talleres Disponibles</div>
            </div>

            <div class="text-center group" data-animate>
                <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center
                            shadow-sm group-hover:scale-110 group-hover:bg-emerald-500 group-hover:text-white
                            transition-all duration-300" aria-hidden="true">
                    <i class="fas fa-user-graduate text-xl"></i>
                </div>
                <div class="text-4xl font-extrabold text-gray-900 mb-1 tabular-nums" data-counter="{{ $stats['estudiantes_inscritos'] }}">
                    {{ $stats['estudiantes_inscritos'] }}
                </div>
                <div class="text-sm font-medium text-gray-500">Estudiantes Inscritos</div>
            </div>

            <div class="text-center group" data-animate>
                <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center
                            shadow-sm group-hover:scale-110 group-hover:bg-violet-500 group-hover:text-white
                            transition-all duration-300" aria-hidden="true">
                    <i class="fas fa-hand-holding-heart text-xl"></i>
                </div>
                <div class="text-4xl font-extrabold text-gray-900 mb-1">100%</div>
                <div class="text-sm font-medium text-gray-500">Gratuitos</div>
            </div>

        </div>
    </div>
</section>

{{-- ── Categorías ───────────────────────────────────────────────────── --}}
<section class="py-20 bg-gray-50">
    <div class="page-container">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <p class="section-eyebrow mb-3">Explorá por interés</p>
            <h2 class="section-title">Categorías de Talleres</h2>
        </div>

        @php
            $iconosPorCategoria = [
                'Tecnología'     => ['icono' => 'fa-microchip',  'color' => 'from-blue-500 to-blue-600',    'bg' => 'bg-blue-50',    'text' => 'text-blue-600',    'descripcion' => 'Programación, desarrollo web, inteligencia artificial y más'],
                'Programación'   => ['icono' => 'fa-code',        'color' => 'from-indigo-500 to-indigo-600', 'bg' => 'bg-indigo-50',  'text' => 'text-indigo-600',  'descripcion' => 'Lenguajes de programación, desarrollo de software y apps'],
                'Negocios'       => ['icono' => 'fa-chart-line',  'color' => 'from-amber-500 to-amber-600',  'bg' => 'bg-amber-50',   'text' => 'text-amber-600',   'descripcion' => 'Emprendimiento, administración y gestión'],
                'Arte'           => ['icono' => 'fa-palette',     'color' => 'from-pink-500 to-pink-600',    'bg' => 'bg-pink-50',    'text' => 'text-pink-600',    'descripcion' => 'Diseño gráfico, ilustración, fotografía y creatividad'],
                'Idiomas'        => ['icono' => 'fa-globe',       'color' => 'from-teal-500 to-teal-600',    'bg' => 'bg-teal-50',    'text' => 'text-teal-600',    'descripcion' => 'Inglés técnico y otros idiomas'],
                'Medio Ambiente' => ['icono' => 'fa-seedling',    'color' => 'from-emerald-500 to-emerald-600','bg' => 'bg-emerald-50','text' => 'text-emerald-600','descripcion' => 'Energías renovables y tecnologías sustentables'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($stats['categorias'] as $categoria)
                @php $cat = $iconosPorCategoria[$categoria] ?? ['icono' => 'fa-book', 'color' => 'from-gray-500 to-gray-600', 'bg' => 'bg-gray-50', 'text' => 'text-gray-600', 'descripcion' => "Talleres extracurriculares de {$categoria}"]; @endphp
                <div class="card card-hover p-6 group" data-animate>
                    <div class="w-12 h-12 mb-4 rounded-2xl {{ $cat['bg'] }} {{ $cat['text'] }} flex items-center justify-center
                                group-hover:bg-gradient-to-br group-hover:{{ $cat['color'] }} group-hover:text-white
                                group-hover:shadow-lg transition-all duration-300" aria-hidden="true">
                        <i class="fas {{ $cat['icono'] }} text-xl"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 mb-1.5">{{ $categoria }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $cat['descripcion'] }}</p>
                </div>
            @empty
                <p class="text-gray-500 col-span-full text-center py-8">Todavía no hay talleres publicados.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ── Sobre la institución ─────────────────────────────────────────── --}}
<section class="py-20 bg-white">
    <div class="page-container">
        <div class="max-w-3xl mx-auto text-center">
            <p class="section-eyebrow mb-3">Desde 1960</p>
            <h2 class="section-title mb-8">Sobre la UTN Facultad Regional Formosa</h2>
            <p class="text-gray-600 text-lg mb-5 leading-relaxed">
                La Facultad Regional Formosa de la Universidad Tecnológica Nacional fue creada en 1960
                y forma ingenieros, licenciados y técnicos universitarios en su sede de calle French 414,
                Formosa, Formosa.
            </p>
            <p class="text-gray-600 text-lg leading-relaxed">
                ExploraUTN nació como un proyecto de estudiantes de la Tecnicatura Universitaria en
                Programación para que la comunidad de la facultad pueda descubrir e inscribirse a talleres
                extracurriculares de forma simple y centralizada.
            </p>
        </div>
    </div>
</section>

{{-- ── Equipo de Desarrollo ────────────────────────────────────────── --}}
<section class="py-20 bg-gray-50 border-t border-gray-100">
    <div class="page-container">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <p class="section-eyebrow mb-3">Detrás del proyecto</p>
            <h2 class="section-title">Nuestro Equipo de Desarrollo</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">

            {{-- Betiana --}}
            <div class="card card-hover p-8 text-center group" data-animate>
                <div class="w-24 h-24 mx-auto mb-6 overflow-hidden rounded-full
                            ring-4 ring-blue-100 group-hover:ring-utn-blue-vivid/30
                            shadow-[0_4px_16px_rgba(0,0,0,0.08)]
                            group-hover:shadow-[0_8px_24px_rgba(37,99,235,0.15)]
                            transition-all duration-300">
                    <img src="{{ asset('img/betiana.jpg') }}" alt="Betiana Ramírez Hermosa" class="w-full h-full object-cover">
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Betiana Ramírez Hermosa</h3>
                <p class="text-utn-blue text-sm font-semibold mb-3">Desarrolladora Full Stack · Técnica Universitaria en Programación</p>
                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    Técnica Universitaria en Programación (UTN). Desarrolladora full stack especializada en construcción
                    de soluciones funcionales, escalables y responsivas, combinando backend y frontend moderno.
                </p>
                <div class="flex justify-center gap-2.5">
                    <a href="http://www.linkedin.com/in/betiana-ramírez-hermosa-730487246"
                       class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-100 text-gray-500
                              hover:bg-utn-blue hover:text-white hover:scale-110 hover:shadow-md
                              transition-all duration-200"
                       target="_blank" rel="noopener noreferrer" aria-label="LinkedIn de Betiana">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z"/>
                        </svg>
                    </a>
                    <a href="https://github.com/BetianaRamirez"
                       class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-100 text-gray-500
                              hover:bg-gray-800 hover:text-white hover:scale-110 hover:shadow-md
                              transition-all duration-200"
                       target="_blank" rel="noopener noreferrer" aria-label="GitHub de Betiana">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Ezequiel --}}
            <div class="card card-hover p-8 text-center group" data-animate>
                <div class="w-24 h-24 mx-auto mb-6 overflow-hidden rounded-full
                            ring-4 ring-emerald-100 group-hover:ring-emerald-500/30
                            shadow-[0_4px_16px_rgba(0,0,0,0.08)]
                            group-hover:shadow-[0_8px_24px_rgba(16,185,129,0.15)]
                            transition-all duration-300">
                    <img src="{{ asset('img/ezequie.jpg') }}" alt="Ezequiel Ramírez Hermosa" class="w-full h-full object-cover">
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Ezequiel Ramírez Hermosa</h3>
                <p class="text-emerald-600 text-sm font-semibold mb-3">Desarrollador Full Stack · Analista en TIC · Técnico Universitario en Programación</p>
                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    Analista en Tecnologías de la Información y la Comunicación y Técnico Universitario en Programación (UTN).
                    Desarrollador full stack especializado en arquitectura de bases de datos, backend robusto y optimización de sistemas.
                </p>
                <div class="flex justify-center gap-2.5">
                    <a href="https://www.linkedin.com/in/ezequielhramirez/"
                       class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-100 text-gray-500
                              hover:bg-utn-blue hover:text-white hover:scale-110 hover:shadow-md
                              transition-all duration-200"
                       target="_blank" rel="noopener noreferrer" aria-label="LinkedIn de Ezequiel">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z"/>
                        </svg>
                    </a>
                    <a href="https://github.com/ezequielhramirez"
                       class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-100 text-gray-500
                              hover:bg-gray-800 hover:text-white hover:scale-110 hover:shadow-md
                              transition-all duration-200"
                       target="_blank" rel="noopener noreferrer" aria-label="GitHub de Ezequiel">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── CTA final ────────────────────────────────────────────────────── --}}
<section class="relative overflow-hidden py-24 md:py-28 text-white bg-gradient-to-br from-gray-950 via-utn-blue to-blue-800">
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute -bottom-40 -left-40 w-[30rem] h-[30rem] rounded-full bg-utn-blue-vivid/15 blur-[100px]"></div>
        <div class="absolute top-0 right-0 w-64 h-64 rounded-full bg-utn-red/15 blur-[80px]"></div>
    </div>

    <div class="relative page-container text-center">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-5">¿Listo para comenzar?</h2>
        <p class="text-xl text-blue-200/90 mb-12 leading-relaxed max-w-xl mx-auto">
            Unite a nuestra comunidad y descubrí nuevas oportunidades de aprendizaje
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            @guest
                <a href="{{ route('register') }}"
                   class="btn-base btn-lg bg-white text-utn-blue font-bold
                          shadow-[0_4px_14px_rgba(0,0,0,0.15)] hover:shadow-[0_8px_25px_rgba(0,0,0,0.2)]
                          hover:-translate-y-0.5">
                    Registrarse Gratis
                </a>
                <a href="{{ route('talleres.publicos') }}"
                   class="btn-base btn-lg bg-white/10 border border-white/20 text-white
                          hover:bg-white/20 backdrop-blur-sm">
                    Explorar Talleres
                </a>
            @else
                <a href="{{ route('dashboard') }}"
                   class="btn-base btn-lg bg-white text-utn-blue font-bold
                          shadow-[0_4px_14px_rgba(0,0,0,0.15)] hover:shadow-[0_8px_25px_rgba(0,0,0,0.2)]
                          hover:-translate-y-0.5">
                    Ir al Dashboard
                </a>
                <a href="{{ route('talleres.publicos') }}"
                   class="btn-base btn-lg bg-white/10 border border-white/20 text-white
                          hover:bg-white/20 backdrop-blur-sm">
                    Explorar Talleres
                </a>
            @endguest
        </div>
    </div>
</section>

@endsection
