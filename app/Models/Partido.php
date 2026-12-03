<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    protected $fillable = [
        'torneo_id',
        'equipo_local_id',
        'equipo_visita_id',
        'fecha_partido',
        'goles_local',
        'goles_visita',
        'estado',
    ];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    public function equipoLocal()
    {
        return $this->belongsTo(Equipo::class, 'equipo_local_id');
    }

    public function equipoVisita()
    {
        return $this->belongsTo(Equipo::class, 'equipo_visita_id');
    }
}