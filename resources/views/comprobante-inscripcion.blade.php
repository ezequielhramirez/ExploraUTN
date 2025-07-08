<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Inscripción</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 28px;
        }
        .header h2 {
            color: #6c757d;
            margin: 10px 0 0 0;
            font-size: 18px;
            font-weight: normal;
        }
        .content {
            margin-bottom: 30px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section h3 {
            color: #343a40;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        .info-item strong {
            color: #495057;
            display: block;
            margin-bottom: 5px;
        }
        .info-item span {
            color: #212529;
            font-weight: bold;
        }
        .status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }
        .status.confirmada {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status.cancelada {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status.completada {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #b8daff;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
            font-size: 14px;
        }
        .qr-code {
            text-align: center;
            margin: 20px 0;
        }
        .verification-code {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-family: monospace;
            font-size: 14px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Universidad Tecnológica Nacional</h1>
            <h2>Comprobante de Inscripción a Taller</h2>
        </div>

        <div class="content">
            <div class="section">
                <h3>Datos del Estudiante</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Nombre Completo:</strong>
                        <span>{{ $inscripcion->user->name }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Email:</strong>
                        <span>{{ $inscripcion->user->email }}</span>
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>Datos del Taller</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Nombre del Taller:</strong>
                        <span>{{ $inscripcion->taller->nombre }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Categoría:</strong>
                        <span>{{ $inscripcion->taller->categoria }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Horario:</strong>
                        <span>{{ $inscripcion->taller->horario }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Ubicación:</strong>
                        <span>{{ $inscripcion->taller->ubicacion }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Fecha de Inicio:</strong>
                        <span>{{ \Carbon\Carbon::parse($inscripcion->taller->fecha_inicio)->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Fecha de Fin:</strong>
                        <span>{{ \Carbon\Carbon::parse($inscripcion->taller->fecha_fin)->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>Datos de la Inscripción</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Número de Inscripción:</strong>
                        <span>#{{ str_pad($inscripcion->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Fecha de Inscripción:</strong>
                        <span>{{ \Carbon\Carbon::parse($inscripcion->fecha_inscripcion)->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Estado:</strong>
                        <span class="status {{ $inscripcion->estado }}">{{ ucfirst($inscripcion->estado) }}</span>
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>Descripción del Taller</h3>
                <div class="info-item" style="grid-column: 1 / -1;">
                    <p style="margin: 0; line-height: 1.6;">{{ $inscripcion->taller->descripcion }}</p>
                </div>
            </div>

            <div class="verification-code">
                <strong>Código de Verificación:</strong>
                UTN-{{ strtoupper(substr(md5($inscripcion->id . $inscripcion->user->id), 0, 8)) }}
            </div>
        </div>

        <div class="footer">
            <p><strong>Fecha de Generación:</strong> {{ $fecha_generacion }}</p>
            <p>Este comprobante es válido como prueba de inscripción al taller.</p>
            <p>Para consultas, contactar a: talleres@utn.edu.ar</p>
        </div>
    </div>
</body>
</html>
