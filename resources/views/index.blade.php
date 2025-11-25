@extends('layouts.cliente')

@section('titulo', "Inicio — Pastelería D'Nokali")

@section('contenido')

{{-- CARRUSEL PRINCIPAL --}}
<div class="container-fluid px-0">
    <div id="homeCarousel" class="carousel slide w-100 overflow-hidden shadow-sm mb-5" data-bs-ride="carousel">

        <div class="carousel-inner">

            {{-- Slide 1 --}}
            <div class="carousel-item active">
                <div class="row g-0 align-items-center" style="background:linear-gradient(120deg,#f7e8ff,#fdeedf);">
                    <div class="col-md-6 p-5">
                        <h2 class="fw-bold text-brown mb-3">Dulces momentos</h2>
                        <p class="text-muted">
                            Pasteles frescos, diseños únicos y sabores premium listos para tus celebraciones.
                        </p>
                        <a href="{{ route('cliente.catalogo') }}" class="btn btn-lavanda text-white rounded-pill px-4 mt-2">
                            Ver catálogo
                        </a>
                    </div>
                    <div class="col-md-6">
                        <img src="https://images.unsplash.com/photo-1528715471579-d1bcf0ba5e83?auto=format&fit=crop&w=1400&q=80"
                             class="d-block w-100" style="object-fit:cover; height:320px;" alt="Pasteles">
                    </div>
                </div>
            </div>

            {{-- Slide 2 --}}
            <div class="carousel-item">
                <div class="row g-0 align-items-center" style="background:linear-gradient(120deg,#fff3e0,#f1e8ff);">
                    <div class="col-md-6 p-5">
                        <h2 class="fw-bold text-brown mb-3">Personaliza tu pedido</h2>
                        <p class="text-muted">Diseña tu pastel ideal junto a nuestros pasteleros.</p>
                        <a href="{{ route('cliente.personalizados.nueva') }}" class="btn btn-lavanda text-white rounded-pill px-4 mt-2">
                            Crear solicitud
                        </a>
                    </div>
                    <div class="col-md-6">
                        <img src="https://images.unsplash.com/photo-1505253758473-96b7015fcd40?auto=format&fit=crop&w=1400&q=80"
                             class="d-block w-100" style="object-fit:cover; height:320px;" alt="Personalizados">
                    </div>
                </div>
            </div>

        </div>

        {{-- Carousel controls --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>

    </div>
</div>


{{-- EXPLORA POR OCASIÓN --}}
<div class="container my-4">
    <h3 class="fw-semibold text-center mb-4">Explora por ocasión</h3>
    <div class="row g-4">

        @foreach ($categorias->take(3) as $cat)
        <div class="col-md-4">
            <a href="{{ route('cliente.catalogo', ['categoria' => $cat->id_categoria]) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="ratio ratio-16x9">
                        <img src="https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?auto=format&fit=crop&w=1200&q=80"
                             class="w-100 h-100" style="object-fit:cover;" alt="{{ $cat->nombre }}">
                    </div>
                    <div class="card-body">
                        <h5 class="fw-semibold text-brown mb-1">{{ $cat->nombre }}</h5>
                        <p class="text-muted small mb-0">Ver catálogo filtrado por esta categoría</p>
                    </div>
                </div>
            </a>
        </div>
        @endforeach

    </div>


    {{-- SERVICIOS --}}
    <div class="mt-5">
        <h3 class="fw-semibold text-center mb-4">Nuestros servicios, a tu medida</h3>

        <div class="row g-4">

            {{-- Servicio 1 --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="ratio ratio-16x9">
                        <img src="https://images.unsplash.com/photo-1511690002384-421007d59aae?auto=format&fit=crop&w=1200&q=80"
                             class="w-100 h-100" style="object-fit:cover;" alt="Catering">
                    </div>
                    <div class="card-body">
                        <h5 class="fw-semibold text-brown">Catering</h5>
                        <p class="text-muted mb-3">Celebra cada momento con mesas dulces y tortas a medida.</p>
                        <a href="{{ route('cliente.catalogo') }}" class="btn btn-danger rounded-pill px-4">
                            Coordina tu evento
                        </a>
                    </div>
                </div>
            </div>

            {{-- Servicio 2 --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="ratio ratio-16x9">
                        <img src="https://images.unsplash.com/photo-1541976844346-f18aeac57e04?auto=format&fit=crop&w=1200&q=80"
                             class="w-100 h-100" style="object-fit:cover;" alt="Corporativos">
                    </div>
                    <div class="card-body">
                        <h5 class="fw-semibold text-brown">Pedidos Corporativos</h5>
                        <p class="text-muted mb-3">Sorprende a tu equipo con detalles personalizados para cada ocasión.</p>
                        <a href="{{ route('cliente.personalizados.nueva') }}" class="btn btn-danger rounded-pill px-4">
                            Coordina tu pedido
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
