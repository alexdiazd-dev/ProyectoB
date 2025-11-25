@props([
    'id' => 'modalProducto',
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content producto-modal shadow-lg border-0">

            <!-- HEADER -->
            <div class="modal-header border-0 pb-0">
                <div class="d-flex flex-column">
                    <h5 class="modal-title fw-semibold" id="modalProductoNombre">Nombre del producto</h5>
                    <small class="text-muted">Detalles completos del producto</small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body pt-0">

                <div class="row g-4">

                    <!-- Imagen -->
                    <div class="col-md-5">
                        <img id="modalProductoImagen" src="" class="img-fluid rounded-4 shadow-sm" style="object-fit:cover;">
                    </div>

                    <!-- Información -->
                    <div class="col-md-7">

                        <h4 class="fw-bold text-brown">
                            S/ <span id="modalProductoPrecio">0.00</span>
                        </h4>

                        <p class="fw-semibold mt-3 mb-1">Descripción</p>
                        <p class="text-muted" id="modalProductoDescripcion"></p>

                        <p class="fw-semibold mt-3 mb-1">Categoría</p>
                        <span 
                            class="badge rounded-pill bg-lavanda-light text-brown"
                            id="modalProductoCategoria"
                        >Categoría</span>

                        <p class="fw-semibold mt-3 mb-1">Etiquetas</p>
                        <div id="modalProductoEtiquetas" class="d-flex flex-wrap gap-2"></div>

                        <div class="mt-4">
                            <button 
                                class="btn btn-lavanda w-100 py-2 rounded-pill fw-semibold d-flex align-items-center justify-content-center"
                                id="modalProductoAgregar"
                            >
                                <i class="bi bi-cart me-2"></i> Agregar al Carrito
                            </button>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@once
    @push('styles')
    <style>
        .producto-modal {
            background: #f9ede5;
            border-radius: 20px;
            padding: 1rem 1.4rem;
            color: #4b3c3a;
            font-family: "Poppins", sans-serif;
        }

        .bg-lavanda-light {
            background-color: #e8defa;
        }
    </style>
    @endpush
@endonce
