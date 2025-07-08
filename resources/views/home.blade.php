@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="text-white py-20" style="background: linear-gradient(to right, #1e3a8a, #cc0027);">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">
                ExploraUTN
            </h1>
            <p class="text-xl md:text-2xl mb-8">
                Descubre y participa en talleres extracurriculares
            </p>
            <div class="bg-yellow-400 text-black px-6 py-3 rounded-full text-lg font-semibold mb-8 inline-block">
                🎉 ¡TODOS LOS TALLERES SON GRATUITOS! 🎉
            </div>
            <p class="text-lg mb-10">
                Amplía tus conocimientos, desarrolla nuevas habilidades y conecta con otros estudiantes
            </p>
            <div class="space-x-4">
                <a href="{{ route('talleres.publicos') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Ver Talleres Disponibles
                </a>
                @guest
                    <a href="{{ route('login') }}" class="bg-transparent border-2 border-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                        Iniciar Sesión
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="bg-transparent border-2 border-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                        Ir al Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>

<!-- Estadísticas -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <div class="text-4xl font-bold text-blue-600 mb-2">50+</div>
                <div class="text-gray-600">Talleres Disponibles</div>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <div class="text-4xl font-bold text-green-600 mb-2">1000+</div>
                <div class="text-gray-600">Estudiantes Inscritos</div>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <div class="text-4xl font-bold text-purple-600 mb-2">100%</div>
                <div class="text-gray-600">Gratuitos</div>
            </div>
        </div>
    </div>
</section>

<!-- Categorías de Talleres -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Categorías de Talleres</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <div class="text-4xl mb-4">💻</div>
                <h3 class="text-xl font-semibold mb-2">Tecnología</h3>
                <p class="text-gray-600">Programación, desarrollo web, inteligencia artificial y más</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <div class="text-4xl mb-4">🎨</div>
                <h3 class="text-xl font-semibold mb-2">Arte y Diseño</h3>
                <p class="text-gray-600">Diseño gráfico, ilustración, fotografía y creatividad</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <div class="text-4xl mb-4">🎵</div>
                <h3 class="text-xl font-semibold mb-2">Música</h3>
                <p class="text-gray-600">Instrumentos, composición, producción musical</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <div class="text-4xl mb-4">🏃</div>
                <h3 class="text-xl font-semibold mb-2">Deportes</h3>
                <p class="text-gray-600">Fútbol, básquet, vóley, actividades físicas</p>
            </div>
        </div>
    </div>
</section>

<!-- Sección de Desarrolladores -->
<section class="py-16 bg-gray-900 text-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Nuestro Equipo de Desarrollo</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!-- Desarrollador 1 -->
            <div class="bg-gray-800 p-8 rounded-lg text-center hover:bg-gray-700 transition">
                <div class="w-24 h-24 mx-auto mb-4 overflow-hidden rounded-full">
                    <img src="{{ asset('img/betiana.jpg') }}" alt="Betiana Ramírez Hermosa" class="w-full h-full object-cover">
                </div>
                <h3 class="text-xl font-semibold mb-2">Betiana Ramírez Hermosa</h3>
                <p class="text-blue-400 mb-3">Estudiante – Full Stack Laravel</p>
                <p class="text-gray-300 mb-4">Estudiante de segundo año de la Tecnicatura Universitaria en Programación (UTN). Apasionada por desarrollar soluciones funcionales y escalables, con interfaces limpias y responsivas. Enfocada en crear sistemas eficientes y robustos utilizando Laravel y tecnologías backend.</p>
                <div class="flex justify-center space-x-4">
                    <a href="http://www.linkedin.com/in/betiana-ramírez-hermosa-730487246" class="text-blue-400 hover:text-blue-300" target="_blank">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z"/>
                        </svg>
                    </a>
                    <a href="https://github.com/BetianaRamirez" class="text-blue-400 hover:text-blue-300" target="_blank">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Desarrollador 2 -->
            <div class="bg-gray-800 p-8 rounded-lg text-center hover:bg-gray-700 transition">
                <div class="w-24 h-24 mx-auto mb-4 overflow-hidden rounded-full">
                    <img src="{{ asset('img/ezequie.jpg') }}" alt="Ezequiel Ramírez Hermosa" class="w-full h-full object-cover">
                </div>
                <h3 class="text-xl font-semibold mb-2">Ezequiel Ramírez Hermosa</h3>
                <p class="text-green-400 mb-3">Estudiante – Full Stack Laravel</p>
                <p class="text-gray-300 mb-4">Estudiante de segundo año en la Tecnicatura Universitaria en Programación (UTN). Enfocado en la lógica de bases de datos, controladores Laravel y organización del código. Apasionado por construir proyectos útiles con buenas prácticas.</p>
                <div class="flex justify-center space-x-4">
                    <a href="https://www.linkedin.com/in/ezequielhramirez/" class="text-green-400 hover:text-green-300" target="_blank">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z"/>
                        </svg>
                    </a>
                    <a href="https://github.com/ezequielhramirez" class="text-green-400 hover:text-green-300" target="_blank">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Llamada a la acción -->
<section class="py-16 text-white" style="background: linear-gradient(to right, #1e3a8a, #cc0027);">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-6">¿Listo para comenzar?</h2>
        <p class="text-xl mb-8">
            Únete a nuestra comunidad de estudiantes y descubre nuevas oportunidades
        </p>
        <div class="space-x-4">
            @guest
                <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Registrarse Gratis
                </a>
                <a href="{{ route('talleres.publicos') }}" class="bg-transparent border-2 border-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                    Explorar Talleres
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Ir al Dashboard
                </a>
                <a href="{{ route('talleres.publicos') }}" class="bg-transparent border-2 border-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                    Explorar Talleres
                </a>
            @endguest
        </div>
    </div>
</section>
@endsection
