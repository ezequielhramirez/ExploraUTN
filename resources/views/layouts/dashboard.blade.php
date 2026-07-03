<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - ExploraUTN')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 antialiased">

    {{-- Overlay móvil --}}
    <div id="sidebar-overlay" class="fixed inset-0 bg-gray-950/50 backdrop-blur-sm z-20 lg:hidden hidden transition-opacity"></div>

    <div class="flex h-screen overflow-hidden">

        {{-- ══ Sidebar ═══════════════════════════════════════════════════ --}}
        <aside id="sidebar"
               class="fixed lg:static inset-y-0 left-0 z-30 w-[260px]
                      bg-white border-r border-gray-200/60
                      flex flex-col
                      -translate-x-full lg:translate-x-0
                      transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]
                      shrink-0 shadow-[4px_0_24px_-6px_rgba(0,0,0,0.06)] lg:shadow-none">

            {{-- Logo --}}
            <div class="h-16 px-5 flex items-center border-b border-gray-100 shrink-0">
                <a href="{{ route('home') }}"
                   class="group flex items-center gap-2.5 font-bold text-gray-900 hover:text-utn-blue transition-colors">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-utn-blue to-utn-blue-vivid
                                 text-white text-sm font-bold flex items-center justify-center
                                 shadow-[0_2px_8px_rgba(30,58,138,0.25)]
                                 group-hover:scale-105 transition-transform duration-200 shrink-0"
                          aria-hidden="true">U</span>
                    <span class="text-[15px] tracking-tight">ExploraUTN</span>
                </a>
            </div>

            {{-- Rol del usuario --}}
            <div class="px-5 pt-5 pb-1 shrink-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold
                    @if (Auth::user()->esAdmin()) bg-violet-50 text-violet-700 ring-1 ring-violet-200/60
                    @elseif (Auth::user()->esProfesor()) bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/60
                    @else bg-blue-50 text-utn-blue ring-1 ring-blue-200/60 @endif">
                    <span class="w-1.5 h-1.5 rounded-full shrink-0
                        @if (Auth::user()->esAdmin()) bg-violet-500
                        @elseif (Auth::user()->esProfesor()) bg-emerald-500
                        @else bg-utn-blue-vivid @endif"></span>
                    @if (Auth::user()->esAdmin()) Administrador
                    @elseif (Auth::user()->esProfesor()) Profesor
                    @else Estudiante
                    @endif
                </span>
            </div>

            {{-- Navegación --}}
            <nav class="flex-1 px-3 overflow-y-auto pb-3" aria-label="Navegación del panel">

                <p class="sidebar-section-label">General</p>

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <i class="fas fa-house w-5 shrink-0 text-[13px]" aria-hidden="true"></i>
                    Dashboard
                </a>

                <a href="{{ route('talleres.publicos') }}"
                   class="{{ request()->routeIs('talleres.publicos') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <i class="fas fa-compass w-5 shrink-0 text-[13px]" aria-hidden="true"></i>
                    Explorar Talleres
                </a>

                @if (Auth::user()->esAdmin() || Auth::user()->esProfesor())
                    <p class="sidebar-section-label">Gestión</p>

                    <a href="{{ route('talleres.crud') }}"
                       class="{{ request()->routeIs('talleres.crud') ? 'sidebar-link-active' : 'sidebar-link' }}">
                        <i class="fas fa-chalkboard w-5 shrink-0 text-[13px]" aria-hidden="true"></i>
                        {{ Auth::user()->esAdmin() ? 'Gestionar Talleres' : 'Mis Talleres' }}
                    </a>

                    <a href="{{ route('inscripciones.crud') }}"
                       class="{{ request()->routeIs('inscripciones.crud') ? 'sidebar-link-active' : 'sidebar-link' }}">
                        <i class="fas fa-users w-5 shrink-0 text-[13px]" aria-hidden="true"></i>
                        Inscripciones
                    </a>

                    <a href="{{ route('asistencia.crud') }}"
                       class="{{ request()->routeIs('asistencia.crud') ? 'sidebar-link-active' : 'sidebar-link' }}">
                        <i class="fas fa-clipboard-check w-5 shrink-0 text-[13px]" aria-hidden="true"></i>
                        Control de Asistencia
                    </a>
                @endif

                @if (Auth::user()->esEstudiante())
                    <p class="sidebar-section-label">Mis actividades</p>

                    <a href="{{ route('inscripciones.crud') }}"
                       class="{{ request()->routeIs('inscripciones.crud') ? 'sidebar-link-active' : 'sidebar-link' }}">
                        <i class="fas fa-clipboard-list w-5 shrink-0 text-[13px]" aria-hidden="true"></i>
                        Mis Inscripciones
                    </a>
                @endif

                <p class="sidebar-section-label">Cuenta</p>

                <a href="{{ route('settings.profile') }}"
                   class="{{ request()->routeIs('settings.*') ? 'sidebar-link-active' : 'sidebar-link' }}">
                    <i class="fas fa-user-circle w-5 shrink-0 text-[13px]" aria-hidden="true"></i>
                    Mi Perfil
                </a>

            </nav>

            {{-- Usuario + Logout --}}
            <div class="p-3 border-t border-gray-100 shrink-0">
                <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50/80 transition-colors">
                    <div class="avatar avatar-sm bg-gradient-to-br from-utn-blue to-utn-blue-vivid text-white shadow-sm">
                        @if (Auth::user()->profilePhotoUrl())
                            <img src="{{ Auth::user()->profilePhotoUrl() }}" alt="" class="w-full h-full object-cover">
                        @else
                            {{ Auth::user()->initials() }}
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-900 truncate leading-tight">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-gray-400 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit"
                                title="Cerrar sesión"
                                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400
                                       hover:text-red-500 hover:bg-red-50 transition-all duration-150">
                            <i class="fas fa-arrow-right-from-bracket text-sm" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>

        </aside>

        {{-- ══ Área principal ════════════════════════════════════════════ --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            {{-- Top bar --}}
            <header class="h-16 bg-white/90 backdrop-blur-xl border-b border-gray-200/50
                           shadow-[0_1px_3px_rgba(0,0,0,0.03)]
                           flex items-center gap-3 px-5 shrink-0">

                {{-- Hamburguesa (solo móvil) --}}
                <button id="sidebar-toggle"
                        type="button"
                        aria-label="Abrir menú lateral"
                        class="lg:hidden w-9 h-9 flex items-center justify-center rounded-xl
                               text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors">
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>

                {{-- Breadcrumb --}}
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-sm text-gray-400 hidden sm:inline font-medium">ExploraUTN</span>
                    <i class="fas fa-chevron-right text-[9px] text-gray-300 hidden sm:inline" aria-hidden="true"></i>
                    <span class="text-sm font-semibold text-gray-800 truncate">@yield('breadcrumb', 'Dashboard')</span>
                </div>

                <div class="flex-1"></div>

                <a href="{{ route('home') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-medium
                          text-gray-500 hover:bg-gray-100 hover:text-utn-blue transition-all duration-150">
                    <i class="fas fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>
                    Ver sitio
                </a>

            </header>

            {{-- Contenido de la página --}}
            <main class="flex-1 overflow-y-auto p-5 md:p-7">
                @yield('content')
                @isset($slot)
                    {{ $slot }}
                @endisset
            </main>

            {{-- Footer mínimo --}}
            <footer class="bg-white border-t border-gray-100 py-3 px-6 shrink-0">
                <p class="text-[11px] text-gray-400 text-center">
                    &copy; {{ now()->year }} ExploraUTN &mdash; UTN Facultad Regional Formosa
                </p>
            </footer>

        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const toggle  = document.getElementById('sidebar-toggle');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
            }

            toggle?.addEventListener('click', () =>
                sidebar.classList.contains('-translate-x-full') ? openSidebar() : closeSidebar()
            );

            overlay?.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') closeSidebar();
            });
        })();
    </script>

    @livewireScripts
</body>
</html>
