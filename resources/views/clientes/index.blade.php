@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Clientes</h1>
  <a href="{{ route('clientes.create') }}" class="btn btn-primary">Nuevo cliente</a>
</div>

@if($clientes->count() === 0)
  <div class="alert alert-warning">No hay clientes aún.</div>
@else
  <div class="card">
    <div class="table-responsive">
      <table class="table table-striped mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Dirección</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach($clientes as $c)
          <tr>
            <td>{{ $c->id }}</td>
            <td>{{ $c->nombre }}</td>
            <td>{{ $c->telefono }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->direccion }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-secondary" href="{{ route('clientes.edit', $c) }}">Editar</a>
              <form class="d-inline" method="POST" action="{{ route('clientes.destroy', $c) }}">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger btn-delete">Eliminar</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $clientes->links() }}
    </div>
  </div>
@endif

<script>
document.addEventListener('click', function(e){
  if(e.target.closest('.btn-delete')){
    e.preventDefault();
    const form = e.target.closest('form');
    Swal.fire({
      title: '¿Eliminar cliente?',
      text: 'Esta acción no se puede deshacer.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sí, eliminar',
      cancelButtonText: 'Cancelar'
    }).then(r => { if(r.isConfirmed) form.submit(); });
  }
});
</script>
@endsection
