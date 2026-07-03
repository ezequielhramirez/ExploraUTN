<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ExploraUTN — Plataforma de talleres extracurriculares gratuitos de la UTN Facultad Regional Formosa.">
    <title>@yield('title', 'ExploraUTN - Talleres Extracurriculares')</title>

    <!-- Inter (Bunny Fonts – GDPR-friendly) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 antialiased">

    <!-- ═══ Navbar ══════════════════════════════════════════════════════ -->
    <nav class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-gray-200/50 shadow-[0_1px_3px_rgba(0,0,0,0.03)]"
         aria-label="Navegación principal">
        <div class="page-container">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <a href="{{ route('home') }}"
                   class="group flex items-center gap-2.5 font-bold text-gray-900 hover:text-utn-blue transition-colors duration-200">
                    <span class="flex items-center justify-center w-9 h-9 rounded-xl text-white text-sm font-bold
                                 bg-gradient-to-br from-utn-blue to-utn-blue-vivid
                                 shadow-[0_2px_8px_rgba(30,58,138,0.25)]
                                 group-hover:shadow-[0_4px_14px_rgba(30,58,138,0.35)]
                                 group-hover:scale-105 transition-all duration-200"
                          aria-hidden="true">U</span>
                    <span class="text-[15px] tracking-tight font-bold">ExploraUTN</span>
                </a>

                <!-- Nav links (desktop) -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'nav-link-active' : 'nav-link' }}">
                        Inicio
                    </a>
                    <a href="{{ route('talleres.publicos') }}"
                       class="{{ request()->routeIs('talleres.publicos') ? 'nav-link-active' : 'nav-link' }}">
                        Talleres
                    </a>
                </div>

                <!-- Auth (desktop) -->
                <div class="hidden md:flex items-center gap-2.5">
                    @auth
                        <div class="relative">
                            <button id="profileDropdown" type="button" aria-haspopup="true" aria-controls="dropdownMenu"
                                    class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl text-sm font-medium text-gray-700
                                           hover:bg-gray-100/80 transition-all duration-150">
                                <span class="avatar avatar-sm bg-gradient-to-br from-utn-blue to-utn-blue-vivid text-white shadow-sm">
                                    @if (Auth::user()->profilePhotoUrl())
                                        <img src="{{ Auth::user()->profilePhotoUrl() }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        {{ Auth::user()->initials() }}
                                    @endif
                                </span>
                                <span class="font-medium max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-[10px] text-gray-400 transition-transform duration-200" id="dropdownIcon" aria-hidden="true"></i>
                            </button>

                            <div id="dropdownMenu" role="menu"
                                 class="absolute right-0 mt-2 w-60 bg-white rounded-2xl
                                        shadow-[0_12px_40px_-8px_rgba(0,0,0,0.12),0_4px_12px_-2px_rgba(0,0,0,0.06)]
                                        ring-1 ring-gray-200/50 py-1.5 z-10 hidden
                                        animate-scale-in origin-top-right">
                                <div class="px-4 py-3 border-b border-gray-100 mb-1">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-[0.12em]">Mi cuenta</p>
                                </div>
                                <a href="{{ route('dashboard') }}" role="menuitem"
                                   class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50/70 hover:text-utn-blue transition-colors rounded-lg mx-1.5">
                                    <i class="fas fa-tachometer-alt w-4 text-gray-400" aria-hidden="true"></i>Dashboard
                                </a>
                                @if (Auth::user()->esAdmin() || Auth::user()->esProfesor())
                                    <a href="{{ route('talleres.crud') }}" role="menuitem"
                                       class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50/70 hover:text-utn-blue transition-colors rounded-lg mx-1.5">
                                        <i class="fas fa-cog w-4 text-gray-400" aria-hidden="true"></i>{{ Auth::user()->esAdmin() ? 'Gestionar Talleres' : 'Mis Talleres' }}
                                    </a>
                                    <a href="{{ route('asistencia.crud') }}" role="menuitem"
                                       class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50/70 hover:text-utn-blue transition-colors rounded-lg mx-1.5">
                                        <i class="fas fa-check-square w-4 text-gray-400" aria-hidden="true"></i>Control de Asistencia
                                    </a>
                                @endif
                                @unless (Auth::user()->esProfesor())
                                    <a href="{{ route('inscripciones.crud') }}" role="menuitem"
                                       class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50/70 hover:text-utn-blue transition-colors rounded-lg mx-1.5">
                                        <i class="fas fa-clipboard-list w-4 text-gray-400" aria-hidden="true"></i>
                                        {{ Auth::user()->esAdmin() ? 'Todas las Inscripciones' : 'Mis Inscripciones' }}
                                    </a>
                                @endunless
                                <div class="border-t border-gray-100 mt-1.5 pt-1.5 mx-1.5">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" role="menuitem"
                                                class="flex items-center gap-2.5 w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors rounded-lg">
                                            <i class="fas fa-sign-out-alt w-4" aria-hidden="true"></i>Cerrar Sesión
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">
                            Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary btn-sm">
                            Registrarse
                        </a>
                    @endauth
                </div>

                <!-- Mobile toggle -->
                <div class="md:hidden">
                    <button id="mobileMenuButton" type="button" aria-controls="mobileMenu" aria-label="Abrir menú de navegación"
                            class="w-10 h-10 flex items-center justify-center rounded-xl text-gray-600 hover:bg-gray-100 transition-colors">
                        <i class="fas fa-bars text-lg" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div id="mobileMenu" class="md:hidden hidden border-t border-gray-100 animate-slide-in-down">
                <div class="px-2 py-4 space-y-1">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-utn-blue bg-blue-50' : 'block rounded-xl px-3.5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50' }}">
                        <i class="fas fa-home mr-2 text-xs" aria-hidden="true"></i>Inicio
                    </a>
                    <a href="{{ route('talleres.publicos') }}" class="{{ request()->routeIs('talleres.publicos') ? 'block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-utn-blue bg-blue-50' : 'block rounded-xl px-3.5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50' }}">
                        <i class="fas fa-chalkboard mr-2 text-xs" aria-hidden="true"></i>Talleres
                    </a>

                    @auth
                        <div class="border-t border-gray-100 pt-3 mt-3 space-y-1">
                            <a href="{{ route('dashboard') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-tachometer-alt mr-2 text-xs text-gray-400" aria-hidden="true"></i>Dashboard
                            </a>
                            @if (Auth::user()->esAdmin() || Auth::user()->esProfesor())
                                <a href="{{ route('talleres.crud') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-cog mr-2 text-xs text-gray-400" aria-hidden="true"></i>{{ Auth::user()->esAdmin() ? 'Gestionar Talleres' : 'Mis Talleres' }}
                                </a>
                                <a href="{{ route('asistencia.crud') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-check-square mr-2 text-xs text-gray-400" aria-hidden="true"></i>Control de Asistencia
                                </a>
                            @endif
                            @unless (Auth::user()->esProfesor())
                                <a href="{{ route('inscripciones.crud') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-clipboard-list mr-2 text-xs text-gray-400" aria-hidden="true"></i>
                                    {{ Auth::user()->esAdmin() ? 'Todas las Inscripciones' : 'Mis Inscripciones' }}
                                </a>
                            @endunless
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left rounded-xl px-3.5 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt mr-2 text-xs" aria-hidden="true"></i>Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="border-t border-gray-100 pt-3 mt-3 space-y-2">
                            <a href="{{ route('login') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Iniciar Sesión
                            </a>
                            <a href="{{ route('register') }}" class="btn-primary w-full">
                                Registrarse
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ═══ Contenido ══════════════════════════════════════════════════ -->
    <main>
        @yield('content')
    </main>

    <!-- ═══ Footer ═════════════════════════════════════════════════════ -->
    <footer class="bg-gray-950 text-white pt-16 pb-8" aria-label="Pie de página">
        <div class="page-container">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 mb-14">

                <!-- Marca -->
                <div class="md:col-span-4">
                    <a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5 text-lg font-bold mb-5">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl text-white text-sm font-bold
                                     bg-gradient-to-br from-utn-blue-vivid to-utn-blue
                                     shadow-[0_2px_8px_rgba(37,99,235,0.3)]
                                     group-hover:scale-105 transition-transform duration-200"
                              aria-hidden="true">U</span>
                        ExploraUTN
                    </a>
                    <p class="text-sm text-gray-400 leading-relaxed max-w-xs">
                        Plataforma de talleres extracurriculares gratuitos de la UTN Facultad Regional Formosa.
                    </p>
                </div>

                <!-- Navegación -->
                <div class="md:col-span-2">
                    <h4 class="text-xs font-bold uppercase tracking-[0.15em] text-gray-500 mb-5">Navegación</h4>
                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition-colors duration-200 inline-flex items-center gap-1.5 group">
                                <span class="w-0 group-hover:w-2 h-px bg-utn-blue-vivid transition-all duration-200"></span>
                                Inicio
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('talleres.publicos') }}" class="text-gray-400 hover:text-white transition-colors duration-200 inline-flex items-center gap-1.5 group">
                                <span class="w-0 group-hover:w-2 h-px bg-utn-blue-vivid transition-all duration-200"></span>
                                Talleres
                            </a>
                        </li>
                        @auth
                        <li>
                            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white transition-colors duration-200 inline-flex items-center gap-1.5 group">
                                <span class="w-0 group-hover:w-2 h-px bg-utn-blue-vivid transition-all duration-200"></span>
                                Dashboard
                            </a>
                        </li>
                        @endauth
                    </ul>
                </div>

                <!-- Contacto -->
                <div class="md:col-span-3">
                    <h4 class="text-xs font-bold uppercase tracking-[0.15em] text-gray-500 mb-5">Contacto</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-envelope mt-0.5 text-gray-600 shrink-0" aria-hidden="true"></i>
                            <span>info@frf.utn.edu.ar</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-phone mt-0.5 text-gray-600 shrink-0" aria-hidden="true"></i>
                            <span>+54 362 443-2683</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-map-marker-alt mt-0.5 text-gray-600 shrink-0" aria-hidden="true"></i>
                            <span>Formosa, Formosa</span>
                        </li>
                    </ul>
                </div>

                <!-- Redes sociales -->
                <div class="md:col-span-3">
                    <h4 class="text-xs font-bold uppercase tracking-[0.15em] text-gray-500 mb-5">Redes Sociales</h4>
                    <div class="flex gap-2.5">
                        <a href="#" class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-800/80 text-gray-400
                                          hover:bg-utn-blue-vivid hover:text-white hover:scale-110 hover:shadow-[0_4px_12px_rgba(37,99,235,0.3)]
                                          transition-all duration-200" aria-label="Facebook de ExploraUTN">
                            <i class="fab fa-facebook-f text-sm" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-800/80 text-gray-400
                                          hover:bg-sky-500 hover:text-white hover:scale-110 hover:shadow-[0_4px_12px_rgba(14,165,233,0.3)]
                                          transition-all duration-200" aria-label="Twitter de ExploraUTN">
                            <i class="fab fa-twitter text-sm" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-800/80 text-gray-400
                                          hover:bg-gradient-to-br hover:from-purple-500 hover:to-pink-500 hover:text-white hover:scale-110
                                          transition-all duration-200" aria-label="Instagram de ExploraUTN">
                            <i class="fab fa-instagram text-sm" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-800/80 text-gray-400
                                          hover:bg-blue-700 hover:text-white hover:scale-110 hover:shadow-[0_4px_12px_rgba(29,78,216,0.3)]
                                          transition-all duration-200" aria-label="LinkedIn de ExploraUTN">
                            <i class="fab fa-linkedin-in text-sm" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-800/80 pt-8 flex flex-col md:flex-row justify-between items-center gap-3 text-xs text-gray-600">
                <p>&copy; {{ now()->year }} ExploraUTN &mdash; UTN Facultad Regional Formosa</p>
                <p>Todos los derechos reservados</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
