<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telefono',
        'fecha_nacimiento',
        'carrera',
        'anio_cursado',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'fecha_nacimiento' => 'date',
            'password' => 'hashed',
        ];
    }

    /**
     * The attributes that should have default values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'estudiante',
    ];

    /**
     * URL pública de la foto de perfil, o null si el usuario no tiene una cargada.
     */
    public function profilePhotoUrl(): ?string
    {
        return $this->profile_photo_path
            ? Storage::disk('public')->url($this->profile_photo_path)
            : null;
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    /**
     * Relación con inscripciones
     */
    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class);
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function esAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Verificar si el usuario es estudiante
     */
    public function esEstudiante()
    {
        return $this->role === 'estudiante';
    }

    /**
     * Verificar si el usuario es profesor
     */
    public function esProfesor()
    {
        return $this->role === 'profesor';
    }

    /**
     * Talleres que este usuario dicta como profesor
     */
    public function talleresQueDicta()
    {
        return $this->hasMany(Taller::class, 'profesor_id');
    }

    // Relación muchos a muchos con talleres a través de inscripciones
    public function talleres()
    {
        return $this->belongsToMany(Taller::class, 'inscripciones')
                    ->withPivot('fecha_inscripcion', 'estado')
                    ->withTimestamps();
    }

    // Relación uno a muchos con asistencias
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}
