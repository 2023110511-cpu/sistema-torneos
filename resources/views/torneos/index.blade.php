@extends('layouts.app')

@section('content')
    <div class="card-custom">
        <h2>Gestión de Torneos</h2>
        <form action="{{ route('torneos.store') }}" method="POST" style="margin-bottom: 2rem;">
            @csrf
            <input type="text" name="nombre" placeholder="Nombre del Torneo" required>
            <input type="text" name="categoria" placeholder="Categoría" required>
            <input type="date" name="fecha_inicio" required>
            <button type="submit" class="btn-primary-custom">Guardar Torneo</button>
        </form>

        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($torneos as $torneo)
                    <tr>
                        <td>{{ $torneo->id }}</td>
                        <td>{{ $torneo->nombre }}</td>
                        <td>{{ $torneo->categoria }}</td>
                        <td><span style="color: green;">{{ $torneo->estado }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No hay torneos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection