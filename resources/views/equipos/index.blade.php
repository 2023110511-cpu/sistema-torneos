@extends('layouts.app')

@section('content')
    <div class="card-custom">
        <h2>Registro de Equipos</h2>

        <!-- Mensaje de éxito -->
        @if(session('success'))
            <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
        @endif

        <!-- Errores de validación -->
        @if($errors->any())
            <ul style="color: red;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <!-- Formulario -->
        <form action="{{ route('equipos.store') }}" method="POST">
            @csrf
            <select name="torneo_id">
                <option value="">Seleccione un torneo</option>
                @foreach($torneos as $torneo)
                    <option value="{{ $torneo->id }}">{{ $torneo->nombre }}</option>
                @endforeach
            </select>

            <input type="text" name="nombre" placeholder="Nombre del equipo">
            <input type="text" name="delegado" placeholder="Nombre del delegado">
            <button type="submit" class="btn-primary-custom">Guardar</button>
        </form>

        <br>

        <!-- Tabla de datos -->
        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Torneo</th>
                    <th>Equipo</th>
                    <th>Delegado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($equipos as $equipo)
                    <tr>
                        <td>{{ $equipo->id }}</td>
                        <td>{{ $equipo->torneo->nombre }}</td>
                        <td>{{ $equipo->nombre }}</td>
                        <td>{{ $equipo->delegado }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection