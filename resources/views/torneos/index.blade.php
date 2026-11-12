@extends('layouts.app')

@section('content')
    <div class="card-custom">
        <h2>Gestión de Torneos</h2>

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
        <form action="{{ route('torneos.store') }}" method="POST">
            @csrf
            <input type="text" name="nombre" placeholder="Nombre del torneo">
            <input type="text" name="categoria" placeholder="Categoría">
            <input type="date" name="fecha_inicio">
            <button type="submit" class="btn-primary-custom">Guardar</button>
        </form>

        <br>

        <!-- Tabla de datos -->
        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Torneo</th>
                    <th>Categoría</th>
                    <th>Fecha Inicio</th>
                </tr>
            </thead>
            <tbody>
                @foreach($torneos as $torneo)
                    <tr>
                        <td>{{ $torneo->id }}</td>
                        <td>{{ $torneo->nombre }}</td>
                        <td>{{ $torneo->categoria }}</td>
                        <td>{{ $torneo->fecha_inicio }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection