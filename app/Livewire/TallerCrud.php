<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Taller;
use Illuminate\Support\Facades\Auth;

class TallerCrud extends Component
{
    use WithPagination;
    
    protected $layout = 'layouts.dashboard';

    // Campos del formulario (usando los campos que YA existen en la BD)
    public $tallerId;
    public $nombre = '';
    public $descripcion = '';
    public $categoria = '';
    public $fecha_inicio = '';
    public $fecha_fin = '';
    public $horario = '';
    public $ubicacion = '';
    public $cupo_maximo = '';
    public $activo = true;

    // Filtros
    public $search = '';

    // Modal
    public $showModal = false;
    public $editMode = false;
    public $showDeleteModal = false;
    public $tallerToDelete = null;

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'descripcion' => 'required|string',
        'categoria' => 'required|string|max:255',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        'horario' => 'required|string|max:255',
        'ubicacion' => 'required|string|max:255',
        'cupo_maximo' => 'required|integer|min:1',
    ];

    public function mount()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Acceso denegado. Solo administradores pueden gestionar talleres.');
        }
    }

    public function create()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $taller = Taller::findOrFail($id);

        $this->tallerId = $taller->id;
        $this->nombre = $taller->nombre;
        $this->descripcion = $taller->descripcion;
        $this->categoria = $taller->categoria;
        // Convertir fechas al formato correcto para inputs tipo date
        $this->fecha_inicio = $taller->fecha_inicio ? \Carbon\Carbon::parse($taller->fecha_inicio)->format('Y-m-d') : '';
        $this->fecha_fin = $taller->fecha_fin ? \Carbon\Carbon::parse($taller->fecha_fin)->format('Y-m-d') : '';
        $this->horario = $taller->horario;
        $this->ubicacion = $taller->ubicacion;
        $this->cupo_maximo = $taller->cupo_maximo;
        $this->activo = $taller->activo;

        $this->editMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            if ($this->editMode) {
                $taller = Taller::findOrFail($this->tallerId);
                $mensaje = 'Taller actualizado exitosamente';
            } else {
                $taller = new Taller();
                $mensaje = 'Taller creado exitosamente';
            }

            $taller->fill([
                'nombre' => $this->nombre,
                'descripcion' => $this->descripcion,
                'categoria' => $this->categoria,
                'fecha_inicio' => $this->fecha_inicio,
                'fecha_fin' => $this->fecha_fin,
                'horario' => $this->horario,
                'ubicacion' => $this->ubicacion,
                'cupo_maximo' => $this->cupo_maximo,
                'activo' => $this->activo,
            ]);

            $taller->save();

            $this->closeModal();
            session()->flash('mensaje', $mensaje);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar el taller: ' . $e->getMessage());
        }
    }

    public function confirmDelete($id)
    {
        $this->tallerToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $taller = Taller::findOrFail($this->tallerToDelete);
        
        if ($taller->inscripciones()->count() > 0) {
            session()->flash('error', 'No se puede eliminar el taller porque tiene inscripciones confirmadas.');
            $this->showDeleteModal = false;
            return;
        }
        
        $taller->delete();
        session()->flash('mensaje', 'Taller eliminado exitosamente');
        $this->showDeleteModal = false;
        $this->tallerToDelete = null;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->tallerToDelete = null;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['tallerId', 'nombre', 'descripcion', 'categoria', 'fecha_inicio', 'fecha_fin', 'horario', 'ubicacion', 'cupo_maximo']);
        $this->activo = true;
        $this->resetValidation();
    }

    public function render()
    {
        $query = Taller::withCount('inscripciones');
        
        if ($this->search) {
            $query->where('nombre', 'like', '%' . $this->search . '%');
        }
        
        $talleres = $query->paginate(10);
        
        return view('livewire.taller-crud', [
            'talleres' => $talleres
        ]);
    }
}
