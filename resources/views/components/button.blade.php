@props([
    'texto' => 'Botón',
    'icono' => null,
    'color' => 'primary',
    'size' => 'md',
    'width' => null,
    'extraClasses' => '',
    'ruta' => null,     {{-- Si existe, el botón será <a>; si no, será <button> --}}
    'type' => 'button', {{-- Para formularios: "submit" --}}
])

{{-- 
    Si existe $ruta → genera <a>
    Si NO existe $ruta → genera <button>
--}}

@if($ruta)
    {{-- MODO ENLACE --}}
    <a 
        href="{{ $ruta }}"
        {{ $attributes->merge(['class' => "btn btn-$size btn-$color rounded-pill fw-semibold $extraClasses"]) }}
        style="{{ $width ? "width: {$width};" : '' }}"
    >
        @if($icono)
            <i class="bi bi-{{ $icono }} me-1"></i>
        @endif
        {{ $texto }}
    </a>

@else
    {{-- MODO BOTÓN REAL (submit) --}}
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => "btn btn-$size btn-$color rounded-pill fw-semibold $extraClasses"]) }}
        style="{{ $width ? "width: {$width};" : '' }}"
    >
        @if($icono)
            <i class="bi bi-{{ $icono }} me-1"></i>
        @endif
        {{ $texto }}
    </button>
@endif


@once
    @push('styles')
        <style>
            /* Botón Ver Detalle */
            .btn-detalle {
                background-color: #9f9fef;
                color: #fff4f4;
            }
            .btn-detalle:hover {
                background-color: #9cccd2;
            }

            /* Botón Editar */
            .btn-editar {
                background-color: #F7ECE4;
                color: #000;
            }
            .btn-editar:hover {
                background-color: #bdd2e6;
            }

            /* Botón Eliminar */
            .btn-eliminar {
                background-color: #E87D99;
                color: #fff;
            }
            .btn-eliminar:hover {
                background-color: #d96a88;
            }

            /* Botón Guardar / Actualizar */
            .btn-guardar {
                background-color: #9f9fef;
                color: #fff;
            }
            .btn-guardar:hover {
                background-color: #8b8bdf;
            }

            /* Botón Cancelar */
            .btn-cancelar {
                background-color: #f2e6dc;
                color: #4b3c3a;
            }
            .btn-cancelar:hover {
                background-color: #e6d3c4;
            }

            /* Botón Agregar */
            .btn-agregar {
                background-color: #A89CF3;
                color: #fff;
            }
            .btn-agregar:hover {
                background-color: #9f92f0;
                box-shadow: 0 4px 10px rgba(168,156,243,0.4);
            }
        </style>
    @endpush
@endonce