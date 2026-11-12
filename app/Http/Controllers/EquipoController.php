<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Torneo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('torneo')->get();
        $torneos = Torneo::all();
        return view('equipos.index', compact('equipos', 'torneos'));
    }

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