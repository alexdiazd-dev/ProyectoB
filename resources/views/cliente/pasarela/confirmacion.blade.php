@extends('layouts.cliente')

@section('franjaSuperior')
    @include('components.franja', [
        'titulo' => 'Confirmación',
        'subtitulo' => 'Inicio'
    ])
@endsection

@section('contenido')

@php
    $metodo = session('metodo_pago'); 
@endphp

<div class="card-pasarela text-center">

    <img src="https://cdn-icons-png.flaticon.com/512/845/845646.png"
         width="110"
         class="mb-4">

    {{-- TÍTULO SEGÚN MÉTODO --}}
    @if($metodo === 'Tarjeta')
        <h4 class="fw-bold text-brown mb-3">¡Pago realizado con éxito!</h4>
        <p class="text-muted">
            Tu pago fue procesado correctamente.  
            Hemos recibido tu pedido y lo estamos preparando.
        </p>

    @elseif($metodo === 'Yape' || $metodo === 'Plin')
        <h4 class="fw-bold text-brown mb-3">¡Pedido registrado!</h4>
        <p class="text-muted">
            Gracias por tu compra.  
            Tu pago por Yape/Plin está pendiente de verificación.
        </p>

    @elseif($metodo === 'Efectivo' || $metodo === 'Contra Entrega')
        <h4 class="fw-bold text-brown mb-3">¡Pedido registrado!</h4>
        <p class="text-muted">
            Pagarás en efectivo al momento de recibir tu pedido.
        </p>

    @else
        <h4 class="fw-bold text-brown mb-3">¡Pedido registrado!</h4>
        <p class="text-muted">
            Hemos recibido tu pedido correctamente.
        </p>
    @endif


    <div class="mt-4">
        <a href="{{ route('cliente.catalogo') }}"
           class="btn btn-lg text-white rounded-pill px-4"
           style="background-color:#A89CF3;">
            Volver al Catálogo
        </a>
    </div>

</div>

@endsection
