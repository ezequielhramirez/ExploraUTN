@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">🔗 API ExploraUTN - Pruebas</h1>
            
            <!-- Documentación -->
            <div class="mb-8">
                <h2 class="text-xl font-semibold mb-4">📋 Endpoints Disponibles</h2>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-2">Base URL: <code class="bg-gray-200 px-2 py-1 rounded">{{ url('/api') }}</code></p>
                    <ul class="space-y-1 text-sm">
                        <li><strong>GET</strong> /docs - Documentación completa</li>
                        <li><strong>GET</strong> /v1/talleres - Todos los talleres</li>
                        <li><strong>GET</strong> /v1/talleres/{id} - Taller específico</li>
                        <li><strong>GET</strong> /v1/talleres/categoria/{categoria} - Por categoría</li>
                        <li><strong>POST</strong> /v1/inscripciones - Crear inscripción</li>
                        <li><strong>GET</strong> /v1/estadisticas - Estadísticas generales</li>
                    </ul>
                </div>
            </div>

            <!-- Pruebas Interactivas -->
            <div class="space-y-6">
                <h2 class="text-xl font-semibold mb-4">🧪 Pruebas Interactivas</h2>
                
                <!-- Botones de prueba -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button onclick="testEndpoint('/api/docs')" 
                            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        📚 Documentación
                    </button>
                    <button onclick="testEndpoint('/api/v1/talleres')" 
                            class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        🎓 Todos los Talleres
                    </button>
                    <button onclick="testEndpoint('/api/v1/talleres/1')" 
                            class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                        🎯 Taller ID: 1
                    </button>
                    <button onclick="testEndpoint('/api/v1/talleres/categoria/Tecnología')" 
                            class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                        🏷️ Categoría: Tecnología
                    </button>
                    <button onclick="testEndpoint('/api/v1/estadisticas')" 
                            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        📊 Estadísticas
                    </button>
                    <button onclick="testInscripcion()" 
                            class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600">
                        ✍️ Crear Inscripción
                    </button>
                </div>
            </div>

            <!-- Resultado -->
            <div class="mt-8">
                <h3 class="text-lg font-semibold mb-4">📤 Respuesta de la API:</h3>
                <div id="api-response" class="bg-gray-900 text-green-400 p-4 rounded-lg min-h-32 font-mono text-sm overflow-auto">
                    <p>Haz clic en algún botón para probar la API...</p>
                </div>
            </div>

            <!-- Links útiles -->
            <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                <h3 class="text-lg font-semibold mb-2">🔗 Enlaces Útiles</h3>
                <ul class="space-y-1">
                    <li><a href="{{ url('/api/docs') }}" target="_blank" class="text-blue-600 hover:underline">📋 Documentación completa de la API</a></li>
                    <li><a href="{{ url('/api/v1/talleres') }}" target="_blank" class="text-blue-600 hover:underline">🎓 Ver todos los talleres (JSON)</a></li>
                    <li><a href="{{ url('/api/v1/estadisticas') }}" target="_blank" class="text-blue-600 hover:underline">📊 Ver estadísticas (JSON)</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function testEndpoint(endpoint) {
    const responseDiv = document.getElementById('api-response');
    responseDiv.innerHTML = '<p>⏳ Cargando...</p>';
    
    fetch(`{{ url('') }}${endpoint}`)
        .then(response => response.json())
        .then(data => {
            responseDiv.innerHTML = `<pre>${JSON.stringify(data, null, 2)}</pre>`;
        })
        .catch(error => {
            responseDiv.innerHTML = `<p class="text-red-400">❌ Error: ${error.message}</p>`;
        });
}

function testInscripcion() {
    const responseDiv = document.getElementById('api-response');
    responseDiv.innerHTML = '<p>⏳ Creando inscripción...</p>';
    
    // Usar datos de ejemplo
    const data = {
        user_id: 1,
        taller_id: 1
    };
    
    fetch('{{ url('/api/v1/inscripciones') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        responseDiv.innerHTML = `<pre>${JSON.stringify(data, null, 2)}</pre>`;
    })
    .catch(error => {
        responseDiv.innerHTML = `<p class="text-red-400">❌ Error: ${error.message}</p>`;
    });
}
</script>
@endsection
