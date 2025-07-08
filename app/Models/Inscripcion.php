<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $table = 'inscripciones';
    
    protected $fillable = [
        'user_id',
        'taller_id',
        'fecha_inscripcion',
        'estado'
    ];

    protected $casts = [
        'fecha_inscripcion' => 'datetime'
    ];

    // Relación muchos a uno con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación muchos a uno con Taller
    public function taller()
    {
        return $this->belongsTo(Taller::class);
    }
}
