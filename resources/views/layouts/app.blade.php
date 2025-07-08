<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ExploraUTN - Talleres Extracurriculares')</title>
    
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
                </div>
                
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 transition">
                        Inicio
                    </a>
                    <a href="{{ route('talleres.publicos') }}" class="text-gray-700 hover:text-blue-600 transition">
                        Talleres
                    </a>
                    
                    @auth
                        <div class="relative">
                            <button id="profileDropdown" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 transition">
                                <span>{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down transition-transform duration-200" id="dropdownIcon"></i>
                            </button>
                            <div id="dropdownMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10 hidden">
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
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 transition">
                            Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            Registrarse
                        </a>
                    @endauth
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobileMenuButton" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile menu -->
            <div id="mobileMenu" class="md:hidden hidden bg-white border-t border-gray-200">
                <div class="px-4 py-2 space-y-2">
                    <a href="{{ route('home') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">
                        Inicio
                    </a>
                    <a href="{{ route('talleres.publicos') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">
                        Talleres
                    </a>
                    
                    @auth
                        <div class="border-t border-gray-200 pt-2">
                            <a href="{{ route('dashboard') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('talleres.crud') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">
                                    <i class="fas fa-cog mr-2"></i>Gestionar Talleres
                                </a>
                            @endif
                            <a href="{{ route('inscripciones.crud') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">
                                <i class="fas fa-clipboard-list mr-2"></i>
                                {{ Auth::user()->role === 'admin' ? 'Todas las Inscripciones' : 'Mis Inscripciones' }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                                @csrf
                                <button type="submit" class="block w-full text-left text-gray-700 hover:text-blue-600 transition py-2">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="border-t border-gray-200 pt-2">
                            <a href="{{ route('login') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">
                                Iniciar Sesión
                            </a>
                            <a href="{{ route('register') }}" class="block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition mt-2">
                                Registrarse
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-semibold mb-4">ExploraUTN</h3>
                    <p class="text-gray-300">
                        Plataforma de talleres extracurriculares de la Universidad Tecnológica Nacional
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Enlaces Rápidos</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Inicio</a></li>
                        <li><a href="{{ route('talleres.publicos') }}" class="text-gray-300 hover:text-white">Talleres</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contacto</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><i class="fas fa-envelope mr-2"></i>info@utn.edu.ar</li>
                        <li><i class="fas fa-phone mr-2"></i>+54 11 1234-5678</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Buenos Aires, Argentina</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Síguenos</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; 2025 ExploraUTN - Universidad Tecnológica Nacional. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Livewire -->
    @livewireScripts
    
    <!-- Dropdown JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Dropdown de perfil
            const profileDropdown = document.getElementById('profileDropdown');
            const dropdownMenu = document.getElementById('dropdownMenu');
            const dropdownIcon = document.getElementById('dropdownIcon');
            
            if (profileDropdown && dropdownMenu) {
                // Toggle dropdown al hacer click en el botón
                profileDropdown.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const isHidden = dropdownMenu.classList.contains('hidden');
                    
                    if (isHidden) {
                        dropdownMenu.classList.remove('hidden');
                        dropdownIcon.classList.add('rotate-180');
                    } else {
                        dropdownMenu.classList.add('hidden');
                        dropdownIcon.classList.remove('rotate-180');
                    }
                });
                
                // Cerrar dropdown al hacer click fuera
                document.addEventListener('click', function(e) {
                    if (!profileDropdown.contains(e.target) && !dropdownMenu.contains(e.target)) {
                        dropdownMenu.classList.add('hidden');
                        dropdownIcon.classList.remove('rotate-180');
                    }
                });
                
                // Cerrar dropdown al presionar Escape
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        dropdownMenu.classList.add('hidden');
                        dropdownIcon.classList.remove('rotate-180');
                    }
                });
            }
            
            // Menú móvil
            const mobileMenuButton = document.getElementById('mobileMenuButton');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const isHidden = mobileMenu.classList.contains('hidden');
                    
                    if (isHidden) {
                        mobileMenu.classList.remove('hidden');
                    } else {
                        mobileMenu.classList.add('hidden');
                    }
                });
                
                // Cerrar menú móvil al hacer click fuera
                document.addEventListener('click', function(e) {
                    if (!mobileMenuButton.contains(e.target) && !mobileMenu.contains(e.target)) {
                        mobileMenu.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
