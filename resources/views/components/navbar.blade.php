<header class="py-3 shadow-sm bg-white">
    <div class="container d-flex align-items-center justify-content-between">

        {{-- LOGO --}}
        <div class="d-flex align-items-center">
            <span class="fs-3 fw-bold" style="color:#7b5cf0;">Pastelería D’Nokali</span>
        </div>

        {{-- BUSCADOR --}}
        <form action="{{ route('cliente.catalogo') }}" method="GET" class="flex-grow-1 mx-4">
            <div class="input-group">
                <input type="text" name="buscar" class="form-control rounded-pill"
                       placeholder="Buscar productos...">
            </div>
        </form>

        {{-- ICONOS --}}
        <div class="d-flex align-items-center gap-4">

            {{-- Cuenta --}}
            @auth
                <a href="{{ route('cliente.perfil') }}" class="text-dark text-decoration-none d-flex align-items-center">
                    <i class="bi bi-person fs-4"></i>
                    <span class="ms-1">{{ auth()->user()->name }}</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="text-dark text-decoration-none d-flex align-items-center">
                    <i class="bi bi-person fs-4"></i>
                    <span class="ms-1">Cuenta</span>
                </a>
            @endauth

            {{-- Carrito --}}
            @php $cant = session('carrito') ? array_sum(array_map(fn($i)=>$i['cantidad'] ?? 1, session('carrito'))) : 0; @endphp
            <button type="button" id="btnCarrito" class="btn btn-link text-dark position-relative p-0">
                <i class="bi bi-cart3 fs-4"></i>
                <span id="carritoContador" class="badge bg-danger position-absolute top-0 start-100 translate-middle" style="{{ $cant > 0 ? '' : 'display:none' }}">{{ $cant }}</span>
            </button>

        </div>
    </div>

    {{-- MENÚ PRINCIPAL --}}
    <nav class="mt-3">
        <div class="container d-flex justify-content-center gap-5">

            <a href="{{ route('cliente.inicio') }}" class="text-dark fw-semibold text-decoration-none">
                Inicio
            </a>

            <a href="{{ route('cliente.nosotros') }}" class="text-dark fw-semibold text-decoration-none">
                Nosotros
            </a>

            <a href="{{ route('cliente.catalogo') }}" class="text-dark fw-semibold text-decoration-none">
                Catálogo
            </a>

        </div>
    </nav>
</header>
