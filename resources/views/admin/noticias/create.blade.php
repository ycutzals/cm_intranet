@extends('admin.layout')

@section('contenido')

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-dark text-white">
    Crear Noticia
</div>

<div class="card-body">

<form method="POST" action="{{ route('admin.noticias.store') }}" enctype="multipart/form-data">
@csrf

<div class="mb-3">
    <label>Título</label>
    <input type="text" name="titulo" class="form-control" required>
</div>

<div class="mb-3">
    <label>Descripción</label>
    <textarea name="descripcion" class="form-control" rows="4"></textarea>
</div>

<div class="mb-3">
    <label>Imagen</label>
    <input type="file" name="imagen" class="form-control">
</div>

<button class="btn btn-success">Guardar</button>

</form>

</div>
</div>
</div>

@endsection