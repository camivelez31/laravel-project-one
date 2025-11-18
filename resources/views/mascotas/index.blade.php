@extends('layouts.app')

@section('title', 'Mascotas')

@section('content')
<div class="container mt-4">
    <h1 class="mb-3">Mascotas</h1>

    <a href="{{ route('mascotas.create') }}" class="btn btn-primary mb-3">
        Nueva mascota
    </a>

    @if ($mascotas->isEmpty())
        <div class="alert alert-warning">
            No hay mascotas registradas.
        </div>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Especie</th>
                    <th>Dueño (cliente)</th>
                    <th>Notas</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mascotas as $mascota)
                    <tr>
                        <td>{{ $mascota->id }}</td>
                        <td>{{ $mascota->nombre }}</td>
                        <td>{{ $mascota->especie }}</td>
                        <td>
                            {{-- puede que alguna mascota aún no tenga cliente --}}
                            {{ $mascota->cliente->nombre ?? 'Sin cliente' }}
                        </td>
                        <td>{{ $mascota->notas }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
