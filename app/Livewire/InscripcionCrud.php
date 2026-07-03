<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Inscripcion;
use App\Models\Taller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class InscripcionCrud extends Component
{
    use WithPagination;
    
    protected $layout = 'layouts.dashboard';
    public $talleres;
    public $estudiantes;

    // Modal y campos del formulario
    public $mostrarFormulario = false;
    public $showConfirmBajaModal = false;
    public $inscripcionParaBaja = null;
    public $inscripcionId;
    public $userId;
    public $tallerId;
    public $fechaInscripcion;
    public $estado = 'confirmada';

    // Filtros
    public $search = '';
    public $filtroEstado = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFiltroEstado(): void
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->authorize('viewAny', Inscripcion::class);
        $this->talleres = Taller::where('activo', true)->get();
        $this->estudiantes = User::where('role', 'estudiante')->get();
    }

    public function actualizarLista()
    {
        // Este método ahora solo se usa para refrescar después de operaciones
        // La lógica de consulta se mueve al método render()
    }

    public function mostrarFormulario()
    {
        $this->resetCampos();
        $this->mostrarFormulario = true;
    }

    public function cancelar()
    {
        $this->resetCampos();
        $this->mostrarFormulario = false;
    }

    public function resetCampos()
    {
        $this->reset(['inscripcionId', 'userId', 'tallerId', 'fechaInscripcion']);
        $this->estado = 'confirmada';
    }

    public function guardar()
    {
        $inscripcion = $this->inscripcionId ? Inscripcion::find($this->inscripcionId) : new Inscripcion();

        $rules = [
            'tallerId' => 'required|exists:talleres,id',
            'fechaInscripcion' => 'required|date',
            'estado' => 'required|in:pendiente,confirmada,cancelada',
        ];

        // Si es admin y está creando una nueva inscripción, validar userId
        if (Auth::user()->role === 'admin' && !$this->inscripcionId) {
            $rules['userId'] = 'required|exists:users,id';
        }

        $this->validate($rules);

        // Verificar cupo disponible
        $taller = Taller::findOrFail($this->tallerId);
        $inscripcionesActivas = $taller->inscripciones()->where('estado', 'confirmada')->count();
        
        if (!$this->inscripcionId && $inscripcionesActivas >= $taller->cupo_maximo) {
            session()->flash('error', 'No hay cupo disponible para este taller');
            return;
        }

        $inscripcion->taller_id = $this->tallerId;
        $inscripcion->fecha_inscripcion = $this->fechaInscripcion;
        $inscripcion->estado = $this->estado;

        // Si es nueva inscripción, asignar el usuario
        if (!$inscripcion->exists) {
            // Si es admin, usar el userId seleccionado, si no, usar el usuario actual
            $inscripcion->user_id = (Auth::user()->role === 'admin' && $this->userId) ? $this->userId : Auth::id();
        }

        $inscripcion->save();

        $this->cancelar();
        session()->flash('mensaje', 'Inscripción guardada exitosamente');
    }

    public function editar($id)
    {
        $inscripcion = Inscripcion::findOrFail($id);

        if (! Auth::user()->can('update', $inscripcion)) {
            session()->flash('error', 'No tienes permiso para editar esta inscripción');
            return;
        }

        $this->inscripcionId = $inscripcion->id;
        $this->tallerId = $inscripcion->taller_id;
        $this->fechaInscripcion = $inscripcion->fecha_inscripcion;
        $this->estado = $inscripcion->estado;

        $this->mostrarFormulario = true;
    }

    public function eliminar($id)
    {
        $inscripcion = Inscripcion::findOrFail($id);

        if (! Auth::user()->can('delete', $inscripcion)) {
            session()->flash('error', 'No tienes permiso para eliminar esta inscripción');
            return;
        }

        $inscripcion->delete();
        session()->flash('mensaje', 'Inscripción eliminada exitosamente');
    }

    public function darseDeBaja($id)
    {
        $inscripcion = Inscripcion::findOrFail($id);

        if (! Auth::user()->can('update', $inscripcion)) {
            session()->flash('error', 'No puedes darte de baja de esta inscripción');
            return;
        }

        // Verificar que la inscripción esté confirmada
        if ($inscripcion->estado !== 'confirmada') {
            session()->flash('error', 'Esta inscripción ya no está confirmada');
            return;
        }

        // Cambiar estado a 'cancelada' en lugar de eliminar
        $inscripcion->estado = 'cancelada';
        $inscripcion->save();
        
        session()->flash('mensaje', 'Te has dado de baja del taller exitosamente');
    }

    public function generarComprobante($id)
    {
        $inscripcion = Inscripcion::with('user', 'taller')->findOrFail($id);
        
        // Solo el estudiante puede generar su propio comprobante
        if ($inscripcion->user_id !== Auth::id()) {
            session()->flash('error', 'No puedes generar este comprobante');
            return null;
        }

        // Datos para el PDF
        $data = [
            'inscripcion' => $inscripcion,
            'fecha_generacion' => now()->format('d/m/Y H:i:s')
        ];

        // Generar PDF
        $pdf = Pdf::loadView('comprobante-inscripcion', $data);
        
        // Descargar PDF
        return response()->streamDownload(
            fn () => print $pdf->output(),
            "comprobante-inscripcion-{$inscripcion->id}.pdf"
        );
    }

    public function render()
    {
        // Construir la consulta base
        $query = Inscripcion::with('user', 'taller');

        // Filtrar según el rol del usuario
        if (Auth::user()->esProfesor()) {
            $query->whereHas('taller', function ($q) {
                $q->where('profesor_id', Auth::id());
            });
        } elseif (Auth::user()->esEstudiante()) {
            $query->where('user_id', Auth::id());
        }

        // Aplicar filtros de búsqueda
        if (!empty($this->search)) {
            $query->whereHas('taller', function ($q) {
                $q->where('nombre', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->filtroEstado)) {
            $query->where('estado', $this->filtroEstado);
        }

        // Paginar resultados
        $inscripciones = $query->paginate(10);

        return view('livewire.inscripcion-crud', [
            'inscripciones' => $inscripciones
        ]);
    }
}
