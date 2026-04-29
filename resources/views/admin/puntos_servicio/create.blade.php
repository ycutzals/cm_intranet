@extends('admin.layout')

@section('contenido')

<div class="container py-4">
    <h2>➕ Nuevo Punto de Servicio</h2>

    <form action="{{ route('admin.puntos-servicio.store') }}" 
          method="POST" 
          enctype="multipart/form-data">
        @csrf

        {{-- Nombre --}}
        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        {{-- Dirección --}}
        <div class="mb-3">
            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control" required>
        </div>

        {{-- Descripción --}}
        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"></textarea>
        </div>

        {{-- Teléfono --}}
        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control">
        </div>

        {{-- Imagen --}}
        <div class="mb-3">
            <label>Imagen</label>
            <input type="file" name="imagen" class="form-control">
        </div>

        {{-- Botones --}}
        <button class="btn btn-success">Guardar</button>
        <a href="{{ route('admin.puntos-servicio.index') }}" class="btn btn-secondary">
            Cancelar
        </a>

    </form>
</div>

@endsection