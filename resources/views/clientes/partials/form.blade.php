<div class="mb-3">
  <label class="form-label">Nombre *</label>
  <input name="nombre" class="form-control" value="{{ old('nombre', $cliente->nombre ?? '') }}" required>
  @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Teléfono</label>
    <input name="telefono" class="form-control" value="{{ old('telefono', $cliente->telefono ?? '') }}">
  </div>
  <div class="col-md-6 mb-3">
    <label class="form-label">Email</label>
    <input name="email" type="email" class="form-control" value="{{ old('email', $cliente->email ?? '') }}">
  </div>
</div>

<div class="mb-3">
  <label class="form-label">Dirección</label>
  <input name="direccion" class="form-control" value="{{ old('direccion', $cliente->direccion ?? '') }}">
</div>
