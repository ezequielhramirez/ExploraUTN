<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencias';
    
    protected $fillable = [
        'user_id',
        'taller_id',
        'fecha',
        'estado',
        'observaciones'
    ];

    protected $casts = [
        'fecha' => 'date'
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
