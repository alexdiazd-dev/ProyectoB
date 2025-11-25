@extends('layouts.app')

@section('titulo', "Registrase | D'Nokali")

@section('contenido')
<div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-10 d-flex w-50">
        <!-- Tarjeta Registro -->
        <div class="card p-4 flex-fill">
            <h3 class="mb-4 text-center">Crear cuenta</h3>

            <form action="{{ route('registro.process') }}" method="POST">
    @csrf

    <div class="row mb-3">
        <div class="col">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" required value="{{ old('nombre') }}">
            @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="col">
            <label class="form-label">Apellido *</label>
            <input type="text" name="apellido" class="form-control" required value="{{ old('apellido') }}">
            @error('apellido') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Correo electrónico *</label>
        <input type="email" name="correo" class="form-control" required value="{{ old('correo') }}">
        @error('correo') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Número de teléfono *</label>
        <input type="text" name="telefono" class="form-control" required value="{{ old('telefono') }}">
        @error('telefono') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Contraseña *</label>
        <input type="password" name="contraseña" class="form-control" required>
        @error('contraseña') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Confirmar contraseña *</label>
        <input type="password" name="contraseña_confirmation" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-lavanda w-100 py-2 mt-3">Crear cuenta</button>
</form>

        </div>
      </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    const icon = toggle.querySelector('i');

    toggle.addEventListener('click', () => {
        const isHidden = password.type === 'password';
        password.type = isHidden ? 'text' : 'password';

        // Alterna el icono del ojo
        icon.classList.toggle('bi-eye', !isHidden);
        icon.classList.toggle('bi-eye-slash', isHidden);

        // Cambia el tooltip (opcional)
        toggle.title = isHidden ? 'Ocultar contraseña' : 'Mostrar contraseña';
    });
</script>