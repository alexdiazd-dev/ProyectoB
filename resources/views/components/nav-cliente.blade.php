@props(['active' => 'catalogo'])

@php
    $navClass = fn($current, $active) => 
        $current === $active
            ? 'btn btn-lavanda rounded-pill d-flex flex-column align-items-center justify-content-center px-4 py-2'
            : 'btn btn-outline-lavanda rounded-pill d-flex flex-column align-items-center justify-content-center px-4 py-2';
@endphp

<div class="row w-100 mx-auto">
    <div class="btn-group rounded-pill mt-4 shadow-sm p-1 d-flex justify-content-center gap-2" style="background: white;" role="group">

        <a href="{{ route('cliente.catalogo') }}" class="{{ $navClass('catalogo', $active) }}">
            <i class="bi bi-box-seam mb-1"></i>
            <span>Catálogo</span>
        </a>

        <a href="{{ route('cliente.personalizados') }}" class="{{ $navClass('personalizados', $active) }}">
            <i class="bi bi-heart mb-1"></i>
            <span>Personalizado</span>
        </a>

        <a href="{{ route('cliente.pedidos') }}" class="{{ $navClass('pedidos', $active) }}">
            <i class="bi bi-cart3 mb-1"></i>
            <span>Mis pedidos</span>
        </a>
    </div>
</div>
