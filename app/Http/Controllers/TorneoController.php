<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use Illuminate\Http\Request;

class TorneoController extends Controller
{
    /**
     * Muestra el listado de todos los torneos registrados en la base de datos
     * junto con el conteo de sus equipos y partidos asociados.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $torneos = Torneo::with(['equipos', 'partidos'])->get();
        return view('torneos.index', compact('torneos'));
    }

    /**
     * Valida y almacena un nuevo torneo en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
        ]);

        Torneo::create($request->only(['nombre', 'categoria', 'fecha_inicio']));

        return redirect()->back()->with('success', 'Torneo creado con éxito');
    }
}