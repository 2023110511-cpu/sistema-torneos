<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Torneo;
use App\Models\Equipo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Puebla la base de datos con un usuario administrador, torneos y equipos de prueba.
     */
    public function run(): void
    {
        // Usuario administrador de prueba para el docente
        User::firstOrCreate(
            ['email' => 'admin@torneos.com'],
            [
                'name' => 'Administrador Torneos',
                'password' => Hash::make('12345678'),
            ]
        );

        // Torneo de prueba 1
        $torneo1 = Torneo::firstOrCreate(
            ['nombre' => 'Copa Interfacultades 2026'],
            [
                'categoria' => 'Fútbol Libre',
                'fecha_inicio' => '2026-11-25',
            ]
        );

        // Torneo de prueba 2
        $torneo2 = Torneo::firstOrCreate(
            ['nombre' => 'Torneo Relámpago Vóley'],
            [
                'categoria' => 'Vóley Mixto',
                'fecha_inicio' => '2026-12-05',
            ]
        );

        // Equipos vinculados al Torneo 1
        Equipo::firstOrCreate(
            ['nombre' => 'Ingeniería FC', 'torneo_id' => $torneo1->id],
            ['delegado' => 'Carlos Mendoza']
        );

        Equipo::firstOrCreate(
            ['nombre' => 'Sistemas United', 'torneo_id' => $torneo1->id],
            ['delegado' => 'Luis Paredes']
        );
    }
}