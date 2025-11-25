@props([
    'id' => null,
    'imagen' => 'default.jpg',
    'nombre' => 'Nombre del producto',
    'precio' => 0.00,
])

<div class="product-card-new">

    {{-- IMAGEN --}}
    <div class="pcn-img-wrapper">
        <img src="{{ asset('storage/' . $imagen) }}" alt="{{ $nombre }}">
    </div>

    {{-- NOMBRE + PRECIO --}}
    <div class="pcn-info">
        <h5 class="pcn-nombre">{{ $nombre }}</h5>
        <span class="pcn-precio">S/ {{ number_format($precio, 2) }}</span>
    </div>

    {{-- BOTONES --}}
    <div class="pcn-buttons">
        <button 
            class="btn-detalle-new btn-modal-producto btn-ver-detalle"
            data-id="{{ $id }}"
            data-nombre="{{ $nombre }}"
            data-precio="{{ $precio }}"
            data-imagen="{{ asset('storage/' . $imagen) }}"
        >
            <i class="bi bi-eye"></i>
            Ver
        </button>

        <button 
            class="btn-agregar-new btn-agregar-carrito"
            data-id="{{ $id }}"
            data-nombre="{{ $nombre }}"
            data-precio="{{ $precio }}"
            data-imagen="{{ $imagen }}"
        >
            <i class="bi bi-cart"></i>
            Agregar
        </button>
    </div>

</div>

@once
@push('styles')
<style>

/* ============================
   CARD NUEVA TIPO PROTOTIPO
===============================*/

.product-card-new {
    width: 330px;
    border-radius: 18px;
    background: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    overflow: hidden;
    padding-bottom: 15px;
    transition: .2s ease;
}
.product-card-new:hover {
    transform: translateY(-4px);
}

/* Imagen grande arriba */
.pcn-img-wrapper img {
    width: 100%;
    height: 260px;
    object-fit: cover;
}

/* Nombre + precio horizontal */
.pcn-info {
    display: flex;
    justify-content: space-between;
    padding: 12px 16px 4px;
    align-items: center;
}
.pcn-nombre {
    font-size: 1rem;
    font-weight: 600;
    color: #4b3c3a;
    margin: 0;
}
.pcn-precio {
    background: #f5eae1;
    padding: 4px 14px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #6b4c3a;
}

/* Botones */
.pcn-buttons {
    display: flex;
    justify-content: space-between;
    padding: 10px 16px;
    gap: 8px;
}

.btn-detalle-new {
    flex: 1;
    background: #f5eae1;
    border: 1px solid #e8d9cf;
    color: #6b4c3a;
    border-radius: 50px;
    padding: 8px 0;
    font-size: 0.9rem;
}
.btn-detalle-new:hover {
    background: #ecd7c9;
}

.btn-agregar-new {
    flex: 1;
    background: #9f9fef;
    color: white;
    border-radius: 50px;
    padding: 8px 0;
    font-size: 0.9rem;
    border: none;
}
.btn-agregar-new:hover {
    background: #8b8bdf;
}

</style>
@endpush
@endonce
