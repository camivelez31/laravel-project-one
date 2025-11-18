@extends('layouts.app')

@section('title', 'Nueva Mascota')

@section('content')

<div class="container mt-4">
    <h1>Nueva Mascota</h1>

    <form action="{{ route('mascotas.store') }}" method="POST">
        @csrf

        <!-- Dueño de la mascota -->
        <div class="mb-3">
            <label for="cliente_id" class="form-label">Dueño (Cliente)</label>
            <select name="cliente_id" id="cliente_id" class="form-select" required>
                <option value="">Seleccione un cliente</option>
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
                @endforeach
            </select>
        </div>

        <!-- Nombre -->
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        <!-- Especie -->
        <div class="mb-3">
            <label for="especie" class="form-label">Especie</label>
            <input type="text" name="especie" id="especie" class="form-control" required>
        </div>

        <!-- Raza -->
        <div class="mb-3">
            <label for="raza" class="form-label">Raza</label>
            <input type="text" name="raza" id="raza" class="form-control">
        </div>

        <!-- Sexo -->
        <div class="mb-3">
            <label for="sexo" class="form-label">Sexo</label>
            <select name="sexo" id="sexo" class="form-select">
                <option value="">Sin definir</option>
                <option value="M">Macho</option>
                <option value="H">Hembra</option>
            </select>
        </div>

        <!-- Fecha nacimiento -->
        <div class="mb-3">
            <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control">
        </div>

        <!-- Notas -->
        <div class="mb-3">
            <label for="notas" class="form-label">Notas</label>
            <textarea name="notas" id="notas" rows="3" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('mascotas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

@endsection
