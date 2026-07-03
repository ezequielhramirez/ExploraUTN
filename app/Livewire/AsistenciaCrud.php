<?php

namespace App\Livewire;

use App\Models\Asistencia;
use App\Models\Taller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AsistenciaCrud extends Component
{
    protected $layout = 'layouts.dashboard';

    public $tallerId = '';
    public $fecha = '';

    /** @var array<int, string> estado por user_id */
    public array $estados = [];

    /** @var array<int, string> observaciones por user_id */
    public array $observaciones = [];

    public function mount(): void
    {
        $this->authorize('viewAny', Asistencia::class);
        $this->fecha = now()->format('Y-m-d');
    }

    public function updatedTallerId(): void
    {
        $this->cargarRegistros();
    }

    public function updatedFecha(): void
    {
        $this->cargarRegistros();
    }

    protected function cargarRegistros(): void
    {
        $this->estados = [];
        $this->observaciones = [];

        if (! $this->tallerId || ! $this->fecha) {
            return;
        }

        $existentes = Asistencia::where('taller_id', $this->tallerId)
            ->where('fecha', $this->fecha)
            ->get()
            ->keyBy('user_id');

        foreach ($this->estudiantesDelTaller() as $estudiante) {
            $existente = $existentes->get($estudiante->id);
            $this->estados[$estudiante->id] = $existente->estado ?? 'presente';
            $this->observaciones[$estudiante->id] = $existente->observaciones ?? '';
        }
    }

    protected function estudiantesDelTaller(): Collection
    {
        if (! $this->tallerId) {
            return collect();
        }

        return Taller::findOrFail($this->tallerId)
            ->inscripciones()
            ->where('estado', 'confirmada')
            ->with('user')
            ->get()
            ->pluck('user');
    }

    public function guardar(): void
    {
        $this->authorize('create', Asistencia::class);

        $this->validate([
            'tallerId' => 'required|exists:talleres,id',
            'fecha' => 'required|date',
        ]);

        // Reutiliza la misma regla de "puede gestionar este taller" que TallerPolicy:
        // un profesor solo puede tomar asistencia de los talleres que él dicta.
        $taller = Taller::findOrFail($this->tallerId);
        $this->authorize('update', $taller);

        foreach ($this->estados as $userId => $estado) {
            Asistencia::updateOrCreate(
                ['user_id' => $userId, 'taller_id' => $this->tallerId, 'fecha' => $this->fecha],
                ['estado' => $estado, 'observaciones' => $this->observaciones[$userId] ?? null]
            );
        }

        session()->flash('mensaje', 'Asistencia guardada exitosamente');
    }

    public function render()
    {
        $talleres = Taller::where('activo', true)
            ->when(Auth::user()->esProfesor(), fn ($query) => $query->where('profesor_id', Auth::id()))
            ->orderBy('nombre')
            ->get();

        return view('livewire.asistencia-crud', [
            'talleres' => $talleres,
            'estudiantes' => $this->estudiantesDelTaller(),
        ]);
    }
}
