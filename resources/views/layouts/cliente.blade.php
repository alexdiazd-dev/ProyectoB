<!DOCTYPE html>
<html lang="es">
<head>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('titulo', 'Pastelería D’Nokali')</title>

        {{-- Bootstrap --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- CSRF para AJAX -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Iconos Bootstrap --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

        {{-- Tu CSS personalizado (opcional) --}}
        <link rel="stylesheet" href="{{ asset('css/cliente.css') }}">

        <style>
            /* Sticky footer layout using flexbox */
            html, body {
                height: 100%;
            }
            body {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
                margin: 0;
                background: inherit;
            }

            /* Main content area grows to fill available space */
            main.site-content {
                flex: 1 0 auto;
                padding-top: 1rem;
                padding-bottom: 1rem;
            }

            /* Ensure footer stays below content and does not overlap */
            footer {
                flex-shrink: 0;
            }
        </style>

        @stack('styles')

    </head>

    <body>

        {{-- Navbar (arriba) --}}
        <x-navbar />

        {{-- Franja superior opcional (sección que puede definir cada vista) --}}
        @hasSection('franjaSuperior')
            @yield('franjaSuperior')
        @endif

        {{-- Contenedor principal que se expande --}}
        <main class="site-content">
            <div class="container">
                @hasSection('contenido')
                    @yield('contenido')
                @else
                    @yield('content')
                @endif
            </div>
        </main>

        {{-- Footer (fuera del main) --}}
        <x-footer />

        {{-- Bootstrap JS --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <script src="{{ asset('js/modal-producto.js') }}"></script>

        <script>
            window.appConfig = {
                isAuth: {{ session()->has('usuario_id') ? 'true' : 'false' }},
                loginUrl: "{{ route('login') }}"
            };
        </script>

        {{-- Componente carrito (sidebar) --}}
        <x-carrito_compras />

        @stack('scripts')

    </body>
    </html>
