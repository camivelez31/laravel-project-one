@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Editar cliente</h1>

<form method="POST" action="{{ route('clientes.update', $cliente) }}" class="card p-3">
  @csrf @method('PUT')

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nombre *</label>
      <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" class="form-control" required maxlength="100">
      @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="col-md-6">
      <label class="form-label">Teléfono</label>
      <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" class="form-control" maxlength="20">
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" name="email" value="{{ old('email', $cliente->email) }}" class="form-control" maxlength="150">
    </div>
    <div class="col-md-6">
      <label class="form-label">Dirección</label>
      <input type="text" name="direccion" value="{{ old('direccion', $cliente->direccion) }}" class="form-control" maxlength="200">
    </div>
  </div>

  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Volver</a>
  </div>
</form>
@endsection
