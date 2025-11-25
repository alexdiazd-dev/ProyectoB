@extends('layouts.cliente')

@section('titulo', 'Catálogo de Productos')

@section('franjaSuperior')
    @include('components.franja', [
        'titulo' => 'Explora nuestros productos',
        'subtitulo' => 'Inicio'
    ])
@endsection

@section('contenido')
<div class="container my-5">

    {{-- TITULO Y TOTAL --}}
    <div class="catalogo-header mb-4">
        <h3 class="fw-semibold text-brown d-flex align-items-center">
            Catálogo de Productos
        </h3>
        <p class="text-muted">{{ $productos_totales }} productos disponibles</p>
    </div>

    {{-- FILTROS --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" action="{{ route('cliente.catalogo') }}">
                @php
                    $optsCategorias = ['todas' => 'Todas las categorías'];
                    foreach ($categorias as $cat) {
                        $optsCategorias[$cat->id_categoria] = $cat->nombre;
                    }
                @endphp

                <x-menu-select 
                    label="Categoría"
                    id="categoria"
                    :options="$optsCategorias"
                    :selected="$categoria"
                    name="categoria"
                    onchange="this.form.submit()"
                />
        </div>

        <div class="col-md-6">
                <x-menu-select 
                    label="Ordenar por"
                    id="orden"
                    name="orden"
                    :options="[
                        'nombre_asc' => 'Nombre (A-Z)',
                        'precio_asc' => 'Precio (menor a mayor)',
                        'precio_desc' => 'Precio (mayor a menor)'
                    ]"
                    :selected="$orden"
                    onchange="this.form.submit()"
                />
            </form>
        </div>
    </div>

    {{-- LISTA DE PRODUCTOS --}}
    <div class="text-center text-muted mt-5">
        <div class="row g-4">

            @foreach ($productos as $producto)
                <div class="col-md-4 d-flex justify-content-center">                  
                    <x-card-producto-cliente
                        :id="$producto->id_producto"
                        :imagen="$producto->imagen"
                        :nombre="$producto->nombre"
                        :descripcion="$producto->descripcion"
                        :precio="$producto->precio"
                        :categoria="$producto->categoria->nombre ?? 'General'"
                    />

                </div>
            @endforeach

        </div>
    </div>

</div>

{{-- MODAL DE DETALLES DEL PRODUCTO --}}
@include('components.modal-producto')

@endsection