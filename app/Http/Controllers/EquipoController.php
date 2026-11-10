<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'torneo_id' => 'required|exists:torneos,id',
            'nombre' => 'required|string|max:255',
            'delegado' => 'required|string|max:255',
        ]);

        Equipo::create($request->all());
        return redirect()->back()->with('success', 'Equipo registrado con éxito');
    }
}