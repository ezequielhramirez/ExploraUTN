@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="card p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">API ExploraUTN — Pruebas</h1>
            <p class="text-sm text-gray-500 mb-6">Herramienta interna para probar los endpoints de la API REST.</p>

            <!-- Documentación -->
            <div class="mb-8">
                <h2 class="section-eyebrow mb-3">Endpoints Disponibles</h2>
                <div class="bg-gray-50 border border-gray-100 rounded-lg p-4">
                    <p class="text-sm text-gray-600 mb-2">Base URL: <code class="bg-gray-200 px-2 py-1 rounded text-xs">{{ url('/api') }}</code></p>
                    <ul class="space-y-1 text-sm text-gray-600">
                        <li><span class="badge-info">GET</span> /docs — Documentación completa</li>
                        <li><span class="badge-info">GET</span> /v1/talleres — Todos los talleres</li>
                        <li><span class="badge-info">GET</span> /v1/talleres/{id} — Taller específico</li>
                        <li><span class="badge-info">GET</span> /v1/talleres/categoria/{categoria} — Por categoría</li>
                        <li><span class="badge-success">POST</span> /v1/inscripciones — Crear inscripción</li>
                        <li><span class="badge-info">GET</span> /v1/estadisticas — Estadísticas generales</li>
                    </ul>
                </div>
            </div>

            <!-- Pruebas Interactivas -->
            <div class="space-y-4">
                <h2 class="section-eyebrow">Pruebas Interactivas</h2>

                <!-- Botones de prueba -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <button onclick="testEndpoint('/api/docs')" class="btn-secondary justify-start">
                        <i class="fas fa-book-open" aria-hidden="true"></i> Documentación
                    </button>
                    <button onclick="testEndpoint('/api/v1/talleres')" class="btn-secondary justify-start">
                        <i class="fas fa-graduation-cap" aria-hidden="true"></i> Todos los Talleres
                    </button>
                    <button onclick="testEndpoint('/api/v1/talleres/1')" class="btn-secondary justify-start">
                        <i class="fas fa-bullseye" aria-hidden="true"></i> Taller ID: 1
                    </button>
                    <button onclick="testEndpoint('/api/v1/talleres/categoria/Tecnología')" class="btn-secondary justify-start">
                        <i class="fas fa-tag" aria-hidden="true"></i> Categoría: Tecnología
                    </button>
                    <button onclick="testEndpoint('/api/v1/estadisticas')" class="btn-secondary justify-start">
                        <i class="fas fa-chart-bar" aria-hidden="true"></i> Estadísticas
                    </button>
                    <button onclick="testInscripcion()" class="btn-primary justify-start">
                        <i class="fas fa-pen" aria-hidden="true"></i> Crear Inscripción
                    </button>
                </div>
            </div>

            <!-- Resultado -->
            <div class="mt-8">
                <h3 class="section-eyebrow mb-3">Respuesta de la API</h3>
                <div id="api-response" class="bg-gray-900 text-green-400 p-4 rounded-lg min-h-32 font-mono text-sm overflow-auto">
                    <p>Haz clic en algún botón para probar la API...</p>
                </div>
            </div>

            <!-- Links útiles -->
            <div class="mt-8 p-4 bg-blue-50 border border-blue-100 rounded-lg">
                <h3 class="section-eyebrow mb-2">Enlaces Útiles</h3>
                <ul class="space-y-1.5 text-sm">
                    <li><a href="{{ url('/api/docs') }}" target="_blank" class="text-utn-blue hover:underline">Documentación completa de la API</a></li>
                    <li><a href="{{ url('/api/v1/talleres') }}" target="_blank" class="text-utn-blue hover:underline">Ver todos los talleres (JSON)</a></li>
                    <li><a href="{{ url('/api/v1/estadisticas') }}" target="_blank" class="text-utn-blue hover:underline">Ver estadísticas (JSON)</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function testEndpoint(endpoint) {
    const responseDiv = document.getElementById('api-response');
    responseDiv.innerHTML = '<p>Cargando...</p>';

    fetch(`{{ url('') }}${endpoint}`)
        .then(response => response.json())
        .then(data => {
            responseDiv.innerHTML = `<pre>${JSON.stringify(data, null, 2)}</pre>`;
        })
        .catch(error => {
            responseDiv.innerHTML = `<p class="text-red-400">Error: ${error.message}</p>`;
        });
}

function testInscripcion() {
    const responseDiv = document.getElementById('api-response');
    responseDiv.innerHTML = '<p>Creando inscripción...</p>';

    // El endpoint ya no acepta "user_id": inscribe siempre al usuario autenticado
    // (sesión actual vía Sanctum stateful), evitando que se pueda inscribir a otra persona.
    const data = {
        taller_id: 1
    };

    fetch('{{ url('/api/v1/inscripciones') }}', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        responseDiv.innerHTML = `<pre>${JSON.stringify(data, null, 2)}</pre>`;
    })
    .catch(error => {
        responseDiv.innerHTML = `<p class="text-red-400">Error: ${error.message}</p>`;
    });
}
</script>
@endsection
