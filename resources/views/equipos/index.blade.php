@extends('layouts.app')

@section('content')
    <div class="card-custom">
        <h2>Módulo Principal: Registro de Equipos</h2>
        <p>Formulario para inscripción de equipos al torneo.</p>

        <!-- Formulario Estático -->
        <form style="display: grid; gap: 10px; max-width: 400px; margin-bottom: 2rem;">
            <input type="text" placeholder="Nombre del Equipo" required>
            <input type="text" placeholder="Nombre del Delegado" required>
            <button type="button" class="btn-primary-custom">Inscribir Equipo</button>
        </form>

        <!-- Tabla Estática -->
        <table class="table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Equipo</th>
                    <th>Delegado</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Los Halcones FC</td>
                    <td>Carlos Mendoza</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Deportivo La Unión</td>
                    <td>Juan Pérez</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection