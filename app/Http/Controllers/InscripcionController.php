<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use App\Services\InscripcionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class InscripcionController extends Controller
{
    public function __construct(private InscripcionService $inscripciones)
    {
    }

    /**
     * Inscribe al usuario autenticado en un taller desde la vista pública de talleres.
     */
    public function store(Taller $taller): RedirectResponse
    {
        try {
            $this->inscripciones->inscribir(Auth::user(), $taller);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('mensaje', "Te has inscrito exitosamente en el taller: {$taller->nombre}");
    }
}
