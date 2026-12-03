<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Torneo;
use Illuminate\Http\Request;

class PartidoController extends Controller
{
    public function index(Request $request)
    {
        $torneos = Torneo::with('equipos')->get();
        $torneoSeleccionadoId = $request->get('torneo_id', $torneos->first()?->id);

        $partidos = Partido::with(['torneo', 'equipoLocal', 'equipoVisita'])
            ->when($torneoSeleccionadoId, fn($q) => $q->where('torneo_id', $torneoSeleccionadoId))
            ->orderBy('fecha_partido', 'asc')
            ->get();

        $equipos = Equipo::with('torneo')->get();

        // Cálculo dinámico de la Tabla de Posiciones del torneo seleccionado
        $tablaPosiciones = [];
        if ($torneoSeleccionadoId) {
            $equiposTorneo = Equipo::where('torneo_id', $torneoSeleccionadoId)->get();
            foreach ($equiposTorneo as $eq) {
                $tablaPosiciones[$eq->id] = [
                    'equipo' => $eq->nombre,
                    'delegado' => $eq->delegado,
                    'pj' => 0, 'pg' => 0, 'pe' => 0, 'pp' => 0,
                    'gf' => 0, 'gc' => 0, 'dg' => 0, 'pts' => 0,
                ];
            }

            $finalizados = Partido::where('torneo_id', $torneoSeleccionadoId)
                ->where('estado', 'Finalizado')
                ->get();

            foreach ($finalizados as $p) {
                if (!isset($tablaPosiciones[$p->equipo_local_id], $tablaPosiciones[$p->equipo_visita_id])) {
                    continue;
                }

                $gl = (int) $p->goles_local;
                $gv = (int) $p->goles_visita;

                $tablaPosiciones[$p->equipo_local_id]['pj']++;
                $tablaPosiciones[$p->equipo_visita_id]['pj']++;
                $tablaPosiciones[$p->equipo_local_id]['gf'] += $gl;
                $tablaPosiciones[$p->equipo_local_id]['gc'] += $gv;
                $tablaPosiciones[$p->equipo_visita_id]['gf'] += $gv;
                $tablaPosiciones[$p->equipo_visita_id]['gc'] += $gl;

                if ($gl > $gv) {
                    $tablaPosiciones[$p->equipo_local_id]['pg']++;
                    $tablaPosiciones[$p->equipo_local_id]['pts'] += 3;
                    $tablaPosiciones[$p->equipo_visita_id]['pp']++;
                } elseif ($gl < $gv) {
                    $tablaPosiciones[$p->equipo_visita_id]['pg']++;
                    $tablaPosiciones[$p->equipo_visita_id]['pts'] += 3;
                    $tablaPosiciones[$p->equipo_local_id]['pp']++;
                } else {
                    $tablaPosiciones[$p->equipo_local_id]['pe']++;
                    $tablaPosiciones[$p->equipo_visita_id]['pe']++;
                    $tablaPosiciones[$p->equipo_local_id]['pts'] += 1;
                    $tablaPosiciones[$p->equipo_visita_id]['pts'] += 1;
                }
            }

            foreach ($tablaPosiciones as &$fila) {
                $fila['dg'] = $fila['gf'] - $fila['gc'];
            }
            unset($fila);

            usort($tablaPosiciones, function ($a, $b) {
                return [$b['pts'], $b['dg'], $b['gf']] <=> [$a['pts'], $a['dg'], $a['gf']];
            });
        }

        return view('partidos.index', compact(
            'torneos',
            'equipos',
            'partidos',
            'tablaPosiciones',
            'torneoSeleccionadoId'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'torneo_id' => 'required|exists:torneos,id',
            'equipo_local_id' => 'required|exists:equipos,id|different:equipo_visita_id',
            'equipo_visita_id' => 'required|exists:equipos,id',
            'fecha_partido' => 'required|date',
        ], [
            'equipo_local_id.different' => 'El equipo local y el equipo visitante deben ser diferentes.',
        ]);

        Partido::create([
            'torneo_id' => $request->torneo_id,
            'equipo_local_id' => $request->equipo_local_id,
            'equipo_visita_id' => $request->equipo_visita_id,
            'fecha_partido' => $request->fecha_partido,
            'estado' => 'Programado',
        ]);

        return redirect()->route('partidos.index', ['torneo_id' => $request->torneo_id])
            ->with('success', 'Partido programado con éxito.');
    }

    public function update(Request $request, Partido $partido)
    {
        $request->validate([
            'goles_local' => 'required|integer|min:0|max:99',
            'goles_visita' => 'required|integer|min:0|max:99',
        ]);

        $partido->update([
            'goles_local' => $request->goles_local,
            'goles_visita' => $request->goles_visita,
            'estado' => 'Finalizado',
        ]);

        return redirect()->route('partidos.index', ['torneo_id' => $partido->torneo_id])
            ->with('success', 'Marcador registrado y tabla de posiciones actualizada.');
    }
}