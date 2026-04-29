@extends('admin.layout')

@section('contenido')

<div class="container mt-4">
    <h2>Nueva Actividad</h2>

    <form method="POST" action="{{ route('admin.actividades.store') }}">
        @csrf

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control">
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Guardar</button>
    </form>
</div>

@endsection