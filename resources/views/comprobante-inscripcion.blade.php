<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Inscripción</title>
    <style>
        :root {
            --utn-blue: #1e3a8a;
            --utn-blue-vivid: #2563eb;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --success-bg: #ecfdf5; --success-text: #065f46; --success-border: #a7f3d0;
            --danger-bg: #fef2f2; --danger-text: #991b1b; --danger-border: #fecaca;
            --info-bg: #f0f9ff; --info-text: #0c4a6e; --info-border: #bae6fd;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background-color: var(--gray-50);
            color: var(--gray-800);
            padding: 24px;
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px -4px rgba(0,0,0,0.08), 0 0 0 1px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        /* Header con gradiente institucional */
        .header {
            background: linear-gradient(135deg, var(--utn-blue) 0%, var(--utn-blue-vivid) 100%);
            color: #fff;
            padding: 32px 32px 28px;
            text-align: center;
        }
        .header h1 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.025em;
            margin-bottom: 4px;
        }
        .header h2 {
            font-size: 14px;
            font-weight: 500;
            opacity: 0.85;
        }

        .content { padding: 32px; }

        .section { margin-bottom: 28px; }
        .section h3 {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--gray-400);
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--gray-100);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .info-item {
            background: var(--gray-50);
            padding: 14px 16px;
            border-radius: 12px;
            border-left: 3px solid var(--utn-blue-vivid);
        }
        .info-item strong {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }
        .info-item span {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-900);
        }
        .info-item.full { grid-column: 1 / -1; }

        /* Status badge */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }
        .status.confirmada {
            background: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
        }
        .status.confirmada::before { background: var(--success-text); }
        .status.cancelada {
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid var(--danger-border);
        }
        .status.cancelada::before { background: var(--danger-text); }
        .status.completada, .status.pendiente {
            background: var(--info-bg);
            color: var(--info-text);
            border: 1px solid var(--info-border);
        }
        .status.completada::before,
        .status.pendiente::before { background: var(--info-text); }

        /* Descripción */
        .description {
            background: var(--gray-50);
            padding: 18px 20px;
            border-radius: 12px;
            color: var(--gray-700);
            line-height: 1.7;
            font-size: 13px;
        }

        /* Código de verificación */
        .verification-code {
            background: var(--gray-50);
            border: 1px dashed var(--gray-200);
            border-radius: 12px;
            padding: 16px 20px;
            text-align: center;
            margin: 24px 0 0;
        }
        .verification-code strong {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 6px;
        }
        .verification-code .code {
            font-family: 'JetBrains Mono', 'Fira Code', monospace;
            font-size: 18px;
            font-weight: 700;
            color: var(--utn-blue);
            letter-spacing: 0.15em;
        }

        .footer {
            text-align: center;
            padding: 20px 32px 28px;
            border-top: 1px solid var(--gray-100);
            font-size: 12px;
            color: var(--gray-500);
        }
        .footer p { margin-bottom: 4px; }

        @media print {
            body { background: #fff; padding: 0; }
            .container { box-shadow: none; border-radius: 0; }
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
                        <strong>Nombre Completo</strong>
                        <span>{{ $inscripcion->user->name }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Email</strong>
                        <span>{{ $inscripcion->user->email }}</span>
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>Datos del Taller</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Nombre del Taller</strong>
                        <span>{{ $inscripcion->taller->nombre }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Categoría</strong>
                        <span>{{ $inscripcion->taller->categoria }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Horario</strong>
                        <span>{{ $inscripcion->taller->horario }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Ubicación</strong>
                        <span>{{ $inscripcion->taller->ubicacion }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Fecha de Inicio</strong>
                        <span>{{ \Carbon\Carbon::parse($inscripcion->taller->fecha_inicio)->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Fecha de Fin</strong>
                        <span>{{ \Carbon\Carbon::parse($inscripcion->taller->fecha_fin)->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>Datos de la Inscripción</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Número de Inscripción</strong>
                        <span>#{{ str_pad($inscripcion->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Fecha de Inscripción</strong>
                        <span>{{ \Carbon\Carbon::parse($inscripcion->fecha_inscripcion)->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Estado</strong>
                        <span class="status {{ $inscripcion->estado }}">{{ ucfirst($inscripcion->estado) }}</span>
                    </div>
                </div>
            </div>

            <div class="section">
                <h3>Descripción del Taller</h3>
                <div class="description">
                    {{ $inscripcion->taller->descripcion }}
                </div>
            </div>

            <div class="verification-code">
                <strong>Código de Verificación</strong>
                <span class="code">UTN-{{ strtoupper(substr(md5($inscripcion->id . $inscripcion->user->id), 0, 8)) }}</span>
            </div>
        </div>

        <div class="footer">
            <p><strong>Fecha de Generación:</strong> {{ $fecha_generacion }}</p>
            <p>Este comprobante es válido como prueba de inscripción al taller.</p>
            <p>Para consultas, contactar a: talleres@frf.utn.edu.ar</p>
        </div>
    </div>
</body>
</html>
