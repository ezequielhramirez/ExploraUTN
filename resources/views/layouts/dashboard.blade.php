<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - ExploraUTN')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Livewire -->
    @livewireStyles
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                        ExploraUTN
                    </a>
                    <div class="hidden md:flex items-center space-x-2 text-gray-500">
                        <span>|</span>
                        <span class="font-medium">{{ Auth::user()->role === 'admin' ? 'Panel de Administración' : 'Panel de Estudiante' }}</span>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- User Menu -->
                    <div class="relative">
                        <button id="dashboardProfileDropdown" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 transition">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            </div>
                            <span class="hidden md:inline">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down transition-transform duration-200" id="dashboardDropdownIcon"></i>
                        </button>
                        <div id="dashboardDropdownMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-20 hidden">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('talleres.crud') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-2"></i>Gestionar Talleres
                                </a>
                            @endif
                            <a href="{{ route('inscripciones.crud') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-clipboard-list mr-2"></i>
                                {{ Auth::user()->role === 'admin' ? 'Todas las Inscripciones' : 'Mis Inscripciones' }}
                            </a>
                            <a href="{{ route('talleres.publicos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-search mr-2"></i>Explorar Talleres
                            </a>
                            <div class="border-t border-gray-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
        @isset($slot)
            {{ $slot }}
        @endisset
    </main>

    <!-- Livewire -->
    @livewireScripts
    
    <!-- Dashboard Dropdown JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dashboardProfileDropdown = document.getElementById('dashboardProfileDropdown');
            const dashboardDropdownMenu = document.getElementById('dashboardDropdownMenu');
            const dashboardDropdownIcon = document.getElementById('dashboardDropdownIcon');
            
            if (dashboardProfileDropdown && dashboardDropdownMenu) {
                // Toggle dropdown al hacer click en el botón
                dashboardProfileDropdown.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const isHidden = dashboardDropdownMenu.classList.contains('hidden');
                    
                    if (isHidden) {
                        dashboardDropdownMenu.classList.remove('hidden');
                        dashboardDropdownIcon.classList.add('rotate-180');
                    } else {
                        dashboardDropdownMenu.classList.add('hidden');
                        dashboardDropdownIcon.classList.remove('rotate-180');
                    }
                });
                
                // Cerrar dropdown al hacer click fuera
                document.addEventListener('click', function(e) {
                    if (!dashboardProfileDropdown.contains(e.target) && !dashboardDropdownMenu.contains(e.target)) {
                        dashboardDropdownMenu.classList.add('hidden');
                        dashboardDropdownIcon.classList.remove('rotate-180');
                    }
                });
                
                // Cerrar dropdown al presionar Escape
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        dashboardDropdownMenu.classList.add('hidden');
                        dashboardDropdownIcon.classList.remove('rotate-180');
                    }
                });
            }
        });
    </script>
</body>
</html>
