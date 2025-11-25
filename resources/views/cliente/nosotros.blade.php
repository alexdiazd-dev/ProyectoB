@extends('layouts.cliente')

@section('titulo', 'Nosotros')

@section('franjaSuperior')
    @include('components.franja', [
        'titulo' => 'Quiénes Somos',
        'subtitulo' => 'Inicio'
    ])
@endsection

@section('contenido')
    <div class="container py-4">
        <h2 class="fw-bold text-brown mb-3">Nosotros</h2>
        <p class="text-muted">Sección en construcción.</p>
    </div>
@endsection
