<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Taller;
use App\Models\Inscripcion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TallerApiController extends Controller
{
    /**
     * Obtener todos los talleres activos
     */
    public function index(): JsonResponse
    {
        $talleres = Taller::where('activo', true)
            ->with(['inscripciones.user'])
            ->orderBy('fecha_inicio', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $talleres->map(function ($taller) {
                return [
                    'id' => $taller->id,
                    'nombre' => $taller->nombre,
                    'descripcion' => $taller->descripcion,
                    'categoria' => $taller->categoria,
                    'fecha_inicio' => $taller->fecha_inicio,
                    'fecha_fin' => $taller->fecha_fin,
                    'horario' => $taller->horario,
                    'ubicacion' => $taller->ubicacion,
                    'cupo_maximo' => $taller->cupo_maximo,
                    'inscripciones_count' => $taller->inscripciones->count(),
                    'cupos_disponibles' => $taller->cupo_maximo - $taller->inscripciones->count(),
                    'activo' => $taller->activo
                ];
            }),
            'message' => 'Talleres obtenidos exitosamente'
        ]);
    }

    /**
     * Obtener un taller específico
     */
    public function show($id): JsonResponse
    {
        $taller = Taller::with(['inscripciones.user', 'asistencias'])
            ->find($id);

        if (!$taller) {
            return response()->json([
                'success' => false,
                'message' => 'Taller no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $taller->id,
                'nombre' => $taller->nombre,
                'descripcion' => $taller->descripcion,
                'categoria' => $taller->categoria,
                'fecha_inicio' => $taller->fecha_inicio,
                'fecha_fin' => $taller->fecha_fin,
                'horario' => $taller->horario,
                'ubicacion' => $taller->ubicacion,
                'cupo_maximo' => $taller->cupo_maximo,
                'activo' => $taller->activo,
                'inscripciones' => $taller->inscripciones->map(function ($inscripcion) {
                    return [
                        'id' => $inscripcion->id,
                        'usuario' => $inscripcion->user->name,
                        'email' => $inscripcion->user->email,
                        'fecha_inscripcion' => $inscripcion->fecha_inscripcion->format('Y-m-d H:i:s'),
                        'estado' => $inscripcion->estado
                    ];
                }),
                'total_inscripciones' => $taller->inscripciones->count(),
                'cupos_disponibles' => $taller->cupo_maximo - $taller->inscripciones->count()
            ],
            'message' => 'Taller obtenido exitosamente'
        ]);
    }

    /**
     * Obtener talleres por categoría
     */
    public function byCategory($categoria): JsonResponse
    {
        $talleres = Taller::where('categoria', $categoria)
            ->where('activo', true)
            ->with(['inscripciones'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $talleres->map(function ($taller) {
                return [
                    'id' => $taller->id,
                    'nombre' => $taller->nombre,
                    'descripcion' => $taller->descripcion,
                    'fecha_inicio' => $taller->fecha_inicio,
                    'fecha_fin' => $taller->fecha_fin,
                    'horario' => $taller->horario,
                    'ubicacion' => $taller->ubicacion,
                    'cupos_disponibles' => $taller->cupo_maximo - $taller->inscripciones->count()
                ];
            }),
            'message' => "Talleres de categoría '{$categoria}' obtenidos exitosamente"
        ]);
    }

    /**
     * Crear una nueva inscripción
     */
    public function inscribir(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'taller_id' => 'required|exists:talleres,id'
        ]);

        $taller = Taller::find($request->taller_id);
        
        if (!$taller->activo) {
            return response()->json([
                'success' => false,
                'message' => 'El taller no está activo'
            ], 400);
        }

        // Verificar cupos disponibles
        $inscripciones_actuales = $taller->inscripciones()->count();
        if ($inscripciones_actuales >= $taller->cupo_maximo) {
            return response()->json([
                'success' => false,
                'message' => 'No hay cupos disponibles para este taller'
            ], 400);
        }

        // Verificar si ya está inscrito
        $existe_inscripcion = Inscripcion::where('user_id', $request->user_id)
            ->where('taller_id', $request->taller_id)
            ->exists();

        if ($existe_inscripcion) {
            return response()->json([
                'success' => false,
                'message' => 'El usuario ya está inscrito en este taller'
            ], 400);
        }

        // Crear inscripción
        $inscripcion = Inscripcion::create([
            'user_id' => $request->user_id,
            'taller_id' => $request->taller_id,
            'fecha_inscripcion' => now(),
            'estado' => 'inscrito'
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'inscripcion_id' => $inscripcion->id,
                'usuario' => $inscripcion->user->name,
                'taller' => $inscripcion->taller->nombre,
                'fecha_inscripcion' => $inscripcion->fecha_inscripcion->format('Y-m-d H:i:s'),
                'estado' => $inscripcion->estado
            ],
            'message' => 'Inscripción realizada exitosamente'
        ], 201);
    }

    /**
     * Obtener estadísticas generales
     */
    public function estadisticas(): JsonResponse
    {
        $total_talleres = Taller::count();
        $talleres_activos = Taller::where('activo', true)->count();
        $total_inscripciones = Inscripcion::count();
        $total_usuarios = User::where('role', 'estudiante')->count();

        $talleres_por_categoria = Taller::selectRaw('categoria, COUNT(*) as total')
            ->groupBy('categoria')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'talleres' => [
                    'total' => $total_talleres,
                    'activos' => $talleres_activos,
                    'inactivos' => $total_talleres - $talleres_activos
                ],
                'inscripciones' => [
                    'total' => $total_inscripciones
                ],
                'usuarios' => [
                    'estudiantes' => $total_usuarios
                ],
                'talleres_por_categoria' => $talleres_por_categoria->map(function ($item) {
                    return [
                        'categoria' => $item->categoria,
                        'cantidad' => $item->total
                    ];
                })
            ],
            'message' => 'Estadísticas obtenidas exitosamente'
        ]);
    }
}
