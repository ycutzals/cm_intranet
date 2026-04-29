@extends('admin.layout')

@section('contenido')

<div class="container mt-4">
    <h2>Editar Actividad</h2>

    <form method="POST" action="{{ route('admin.actividades.update', $actividad->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" value="{{ $actividad->nombre }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control">{{ $actividad->descripcion }}</textarea>
        </div>

        <button class="btn btn-primary">Actualizar</button>
    </form>
</div>

@endsection