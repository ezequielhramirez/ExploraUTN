<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TallerDetailResource;
use App\Http\Resources\TallerResource;
use App\Models\Taller;
use App\Models\Inscripcion;
use App\Models\User;
use App\Services\InscripcionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class TallerApiController extends Controller
{
    public function __construct(private InscripcionService $inscripciones)
    {
    }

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
            'data' => TallerResource::collection($talleres),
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
            'data' => new TallerDetailResource($taller),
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
     * Inscribir al usuario autenticado (vía Sanctum) en un taller.
     *
     * Antes este endpoint aceptaba un "user_id" arbitrario en el body sin
     * verificar que coincidiera con el usuario autenticado, permitiendo que
     * cualquiera inscribiera a cualquier otro usuario. Ahora siempre usa
     * $request->user() y delega las reglas de cupo/duplicados a InscripcionService.
     */
    public function inscribir(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'taller_id' => 'required|exists:talleres,id',
        ]);

        $taller = Taller::findOrFail($validated['taller_id']);

        try {
            $inscripcion = $this->inscripciones->inscribir($request->user(), $taller);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }

        $inscripcion->load('user', 'taller');

        return response()->json([
            'success' => true,
            'data' => [
                'inscripcion_id' => $inscripcion->id,
                'usuario' => $inscripcion->user->name,
                'taller' => $inscripcion->taller->nombre,
                'fecha_inscripcion' => $inscripcion->fecha_inscripcion->format('Y-m-d H:i:s'),
                'estado' => $inscripcion->estado,
            ],
            'message' => 'Inscripción realizada exitosamente',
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
