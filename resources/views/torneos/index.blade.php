@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Gestión de Torneos</h1>
            <p class="page-subtitle">Administra las competencias, categorías y fechas oficiales de inicio.</p>
        </div>
        <div class="stat-pill">
            Total Torneos: <strong>{{ $torneos->count() }}</strong>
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
        <h2 class="card-title">Registrar Nuevo Torneo</h2>
        <form action="{{ route('torneos.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-group">
                <label for="nombre">Nombre del Torneo</label>
                <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}" placeholder="Ej. Copa UDH 2026">
            </div>

            <div class="form-group">
                <label for="categoria">Categoría / Disciplina</label>
                <input type="text" id="categoria" name="categoria" class="form-control" value="{{ old('categoria') }}" placeholder="Ej. Fútbol Libre / Vóley">
            </div>

            <div class="form-group">
                <label for="fecha_inicio">Fecha de Inicio</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}">
            </div>

            <div class="form-group">
                <button type="submit" class="btn-primary-custom" style="width: 100%;">+ Guardar Torneo</button>
            </div>
        </form>
    </div>

    <div class="card-custom">
        <h2 class="card-title">Listado de Torneos Registrados</h2>
        <div class="table-wrapper">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Torneo</th>
                        <th>Categoría</th>
                        <th>Fecha de Inicio</th>
                        <th>Equipos Inscritos</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($torneos as $torneo)
                        <tr>
                            <td><strong>#{{ $torneo->id }}</strong></td>
                            <td style="font-weight: 600;">{{ $torneo->nombre }}</td>
                            <td><span class="badge-cat">{{ $torneo->categoria }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($torneo->fecha_inicio)->format('d/m/Y') }}</td>
                            <td>{{ $torneo->equipos->count() }} equipo(s)</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">No hay torneos registrados todavía. Crea el primero arriba.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection