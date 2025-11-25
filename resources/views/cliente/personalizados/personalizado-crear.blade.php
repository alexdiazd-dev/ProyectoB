@extends('layouts.cliente')

@section('titulo', "Nueva Solicitud de Producto Personalizado")

@section('franjaSuperior')
    @include('components.franja', [
        'titulo' => 'Crear Producto Personalizado',
        'subtitulo' => 'Inicio'
    ])
@endsection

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
        <input class="form-control rounded-pill me-2" type="search" placeholder="Buscar productos..." aria-label="Buscar">
    </form>

    <x-button 
        icono="cart3"
        texto=""
        color="agregar"
        size="sm"
        extraClasses="d-flex align-items-center justify-content-center ms-2"
        type="button"
        id="btnCarrito"
        style="padding: 0.45rem 0.7rem; border-radius: 50%; width: 40px; height: 40px;"
    />

    <x-cerrar_sesion />
@endsection

@section('barra_navegacion')
    <x-nav-cliente active="personalizados" />
@endsection

@section('contenido')
<div class="container my-5">

    <div class="p-4 rounded-4 mb-4 shadow-sm" style="background: linear-gradient(120deg, #f7e8ff, #fdeedf);">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="fw-semibold text-brown mb-1">Crear Producto Personalizado</h3>
                <p class="text-muted mb-0">Diseña tu producto perfecto con nuestros expertos pasteleros</p>
            </div>

            <a href="{{ route('cliente.personalizados') }}" 
               class="btn btn-outline-secondary rounded-pill px-4 shadow-sm"
               style="border-color:#cbb4f6;color:#4b3c3a;">
                <i class="bi bi-arrow-left me-2"></i> Volver
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body px-4 py-5" style="background: #fffaf8;">

            <h5 class="fw-semibold mb-3 text-brown">Nueva Solicitud de Producto Personalizado</h5>
            <p class="text-muted mb-4">Describe tu producto ideal y nuestros pasteleros te ayudarán a crearlo</p>

            <form method="POST" action="{{ route('cliente.personalizados.guardar') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold text-brown">Descripción del Producto *</label>
                    <textarea
                        name="descripcion"
                        class="form-control rounded-4 border-0 shadow-sm @error('descripcion') is-invalid @enderror"
                        rows="3"
                        required
                        placeholder="Describe detalladamente cómo quieres tu producto personalizado..."
                        style="background-color:#fdf8f4;"
                    >{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-brown">Tamaño *</label>
                        <select
                            name="tamano"
                            class="form-select rounded-4 border-0 shadow-sm @error('tamano') is-invalid @enderror"
                            required
                            style="background-color:#fdf8f4;"
                        >
                            <option value="">Selecciona el tamaño</option>
                            <option value="Pequeño (15cm)" {{ old('tamano') == 'Pequeño (15cm)' ? 'selected' : '' }}>Pequeño (15cm)</option>
                            <option value="Mediano (20cm)" {{ old('tamano') == 'Mediano (20cm)' ? 'selected' : '' }}>Mediano (20cm)</option>
                            <option value="Grande (3 pisos)" {{ old('tamano') == 'Grande (3 pisos)' ? 'selected' : '' }}>Grande (3 pisos)</option>
                        </select>
                        @error('tamano')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-brown">Sabor *</label>
                        <select
                            name="sabor"
                            class="form-select rounded-4 border-0 shadow-sm @error('sabor') is-invalid @enderror"
                            required
                            style="background-color:#fdf8f4;"
                        >
                            <option value="">Selecciona el sabor</option>
                            @foreach(['Vainilla','Chocolate','Red Velvet','Fresa','Combinado'] as $sabor)
                                <option value="{{ $sabor }}" {{ old('sabor') == $sabor ? 'selected' : '' }}>{{ $sabor }}</option>
                            @endforeach
                        </select>
                        @error('sabor')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-4 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-brown">Ocasión</label>
                        <select
                            name="ocasion"
                            class="form-select rounded-4 border-0 shadow-sm @error('ocasion') is-invalid @enderror"
                            style="background-color:#fdf8f4;"
                        >
                            <option value="">Selecciona la ocasión</option>
                            @foreach(['Cumpleaños','Boda','Aniversario','Corporativo','Otro'] as $oc)
                                <option value="{{ $oc }}" {{ old('ocasion') == $oc ? 'selected' : '' }}>{{ $oc }}</option>
                            @endforeach
                        </select>
                        @error('ocasion')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="form-label fw-semibold text-brown">Imagen de Referencia</label>
                    <div class="input-group rounded-4 shadow-sm" style="background-color:#fdf8f4;">
                        <span class="input-group-text border-0" style="background-color:#fdf8f4;">
                            <i class="bi bi-upload"></i>
                        </span>
                        <input
                            type="file"
                            name="imagen_referencia"
                            class="form-control border-0 @error('imagen_referencia') is-invalid @enderror"
                            accept="image/*"
                        >
                    </div>
                    @error('imagen_referencia')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Opcional: Sube una imagen para inspirar tu diseño.</small>
                </div>

                <div class="mt-4">
                    <label class="form-label fw-semibold text-brown">Notas Adicionales</label>
                    <textarea
                        name="notas_adicionales"
                        class="form-control rounded-4 border-0 shadow-sm @error('notas_adicionales') is-invalid @enderror"
                        rows="3"
                        placeholder="Alergias, preferencias especiales, detalles importantes..."
                        style="background-color:#fdf8f4;"
                    >{{ old('notas_adicionales') }}</textarea>
                    @error('notas_adicionales')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end mt-4 gap-3">
                    <button type="submit" class="btn btn-lavanda rounded-pill px-4 py-2 text-white">
                        Enviar Solicitud
                    </button>
                    <a href="{{ route('cliente.personalizados') }}" 
                       class="btn rounded-pill px-4 py-2 shadow-sm"
                       style="background-color:#f8e8db;color:#4b3c3a;font-weight:500;">
                        Cancelar
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
