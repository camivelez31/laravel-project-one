<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Vet</title>
  <!-- Bootstrap 5 (rápido por CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">Admin Veterinaria</a>
    <a class="btn btn-outline-light" href="{{ route('clientes.index') }}">Clientes</a>
  </div>
</nav>

<main class="container">
  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert para mensajes -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
@if(session('message'))
  const m = @json(session('message'));
  Swal.fire({title: m.title, icon: m.type, timer: 1500, showConfirmButton:false});
@endif
</script>
</body>
</html>
