<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Taller extends Model
{
    protected $table = 'talleres';
    
    protected $fillable = [
        'profesor_id',
        'nombre',
        'descripcion',
        'categoria',
        'fecha_inicio',
        'fecha_fin',
        'horario',
        'ubicacion',
        'cupo_maximo',
        'activo'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean'
    ];

    // Relación uno a muchos con inscripciones
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }

    // Relación con el profesor a cargo del taller
    public function profesor()
    {
        return $this->belongsTo(User::class, 'profesor_id');
    }

    // Relación muchos a muchos con usuarios a través de inscripciones
    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'inscripciones')
                    ->withPivot('fecha_inscripcion', 'estado')
                    ->withTimestamps();
    }

    // Relación uno a muchos con asistencias
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}
