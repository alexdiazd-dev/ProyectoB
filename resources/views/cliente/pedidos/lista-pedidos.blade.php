@extends('layouts.cliente')

@section('titulo', 'Mis Pedidos')

@section('nav_bar')
    <a class="navbar-brand d-flex align-items-center" href="{{ route('index') }}">
        <div class="rounded-circle bg-light border text-center me-2" 
            style="width:35px;height:35px;line-height:35px;">
            D'N
        </div>
        <div class="lh-1">
            D'Nokali <br>
            <small class="text-muted mt-0" style="font-size: 0.8rem;">Portal Cliente</small>
        </div>
    </a>

    <form class="d-flex ms-auto me-3" role="search">
        <input class="form-control rounded-pill me-2" type="search" placeholder="Buscar pedidos..." aria-label="Buscar">
    </form>

    <div class="d-flex align-items-center me-3 position-relative">
        <x-button 
            icono="cart3"
            texto=""
            color="agregar"
            size="sm"
            extraClasses="d-flex align-items-center justify-content-center"
            type="button"
            id="btnCarrito"
            style="padding: 0.45rem 0.7rem; border-radius: 50%; width: 40px; height: 40px;"
        />

        <span 
            id="carritoContador"
            class="position-absolute translate-middle badge rounded-pill"
            style="
                top: 0;
                right: -6px;
                background-color: #ff6f91;
                color: #fff;
                font-size: 0.65rem;
                padding: 0.15rem 0.4rem;
            "
        >0</span>
    </div>

    @if(session()->has('usuario_id'))
    <div class="d-flex align-items-center gap-3">
        <div class="text-end">
            <strong>{{ session('nombre') }}</strong><br>
            <small class="text-muted">{{ session('correo') }}</small>
        </div>
    </div>
    @endif

    <x-cerrar_sesion />
@endsection

@section('barra_navegacion')
    <x-nav-cliente active="pedidos" />
@endsection

@section('franjaSuperior')
    @include('components.franja', [
        'titulo' => 'Mis Pedidos',
        'subtitulo' => 'Inicio'
    ])
@endsection

@section('contenido')
<div class="container my-5">
    <div class="p-4 rounded-4 mb-4 shadow-sm" style="background: linear-gradient(135deg, #f8edff, #fef6ec);">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="fw-semibold text-brown mb-1">Mis Pedidos</h3>
                <p class="text-muted mb-0">Revisa el estado de tus pedidos y pagos de un vistazo</p>
            </div>
            <div class="d-flex align-items-center gap-2 text-muted small flex-wrap">
                <span class="badge status-success px-3 py-2">Pagado / Entregado</span>
                <span class="badge status-warning px-3 py-2">Pendiente</span>
                <span class="badge status-danger px-3 py-2">Cancelado</span>
            </div>
        </div>
    </div>

    <!-- Cards de los pedidos -->
    <div class="row gy-3">
        @forelse ($pedidos as $pedido)
            <div class="col-12">

                <x-card_pedido 
                    :image="$pedido->image_url"
                    :entrega="$pedido->fecha_entrega"
                    :estado="$pedido->estado"
                    :estadoClass="$pedido->estado_class"
                    :product="$pedido->producto_nombre"
                    :total="$pedido->total"
                    :ver="route('cliente.pedidos.detalles', $pedido->id_pedido)"
                >
                    Cantidad: {{ $pedido->cantidad ?? 1 }}
                </x-card_pedido>

            </div>
        @empty
            <div class="text-center text-muted py-5">
                Aún no tienes pedidos.
            </div>
        @endforelse
    </div> 
</div>
@endsection
