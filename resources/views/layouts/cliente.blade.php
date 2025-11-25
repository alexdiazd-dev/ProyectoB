<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pastelería D’Nokali</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Iconos Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Tu CSS personalizado (opcional) --}}
    <link rel="stylesheet" href="{{ asset('css/cliente.css') }}">

    @stack('styles')

</head>

<body class="bg-light">

    {{-- HEADER NUEVO --}}
    @include('components.navbar')

    {{-- CONTENIDO DE LA VISTA --}}
    <main class="container py-4">
        @yield('content')
    </main>
    @include('components.footer')


    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/modal-producto.js') }}"></script>

</body>
</html>
