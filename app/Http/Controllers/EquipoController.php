<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Torneo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Muestra el listado de todos los torneos registrados en la base de datos.
     *
     * @return \Illuminate\View\View
     */

    public function index()
    {
        $equipos = Equipo::with('torneo')->get();
        $torneos = Torneo::all();
        return view('equipos.index', compact('equipos', 'torneos'));
    }

    /**
     * Valida y registra un nuevo equipo asociado a un torneo existente.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */

    public function store(Request $request)
    {
        $request->validate([
            'torneo_id' => 'required|exists:torneos,id',
            'nombre' => 'required|string|max:255',
            'delegado' => 'required|string|max:255',
        ]);

        Equipo::create($request->only(['torneo_id', 'nombre', 'delegado']));

        return redirect()->back()->with('success', 'Equipo registrado con éxito');
    }
}