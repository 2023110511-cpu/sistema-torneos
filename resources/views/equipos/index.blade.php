@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Registro de Equipos</h1>
            <p class="page-subtitle">Inscribe clubes y delegados vinculándolos a un torneo activo.</p>
        </div>
        <div class="stat-pill">
            Total Equipos: <strong>{{ $equipos->count() }}</strong>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Por favor corrige los siguientes errores:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-custom">
        <h2 class="card-title">Inscribir Nuevo Equipo</h2>
        <form action="{{ route('equipos.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-group">
                <label for="torneo_id">Torneo Asignado</label>
                <select id="torneo_id" name="torneo_id" class="form-control">
                    <option value="">-- Seleccione un torneo --</option>
                    @foreach($torneos as $torneo)
                        <option value="{{ $torneo->id }}" {{ old('torneo_id') == $torneo->id ? 'selected' : '' }}>
                            {{ $torneo->nombre }} ({{ $torneo->categoria }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="nombre">Nombre del Equipo</label>
                <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" placeholder="Ej. Real Ingeniería FC">
            </div>

            <div class="form-group">
                <label for="delegado">Nombre del Delegado</label>
                <input type="text" id="delegado" name="delegado" class="form-control" value="{{ old('delegado') }}" placeholder="Ej. Carlos Mendoza">
            </div>

            <div class="form-group">
                <button type="submit" class="btn-primary-custom" style="width: 100%;">+ Inscribir Equipo</button>
            </div>
        </form>
    </div>

    <div class="card-custom">
        <h2 class="card-title">Equipos Participantes</h2>
        <div class="table-wrapper">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Torneo</th>
                        <th>Nombre del Equipo</th>
                        <th>Delegado Responsable</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipos as $equipo)
                        <tr>
                            <td><strong>#{{ $equipo->id }}</strong></td>
                            <td><span class="badge-torneo">{{ $equipo->torneo->nombre }}</span></td>
                            <td style="font-weight: 600;">{{ $equipo->nombre }}</td>
                            <td>{{ $equipo->delegado }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">Aún no hay equipos inscritos en los torneos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection