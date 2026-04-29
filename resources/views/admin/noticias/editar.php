@extends('admin.layout')

@section('contenido')

<div class="container mt-4">

<div class="card">

<div class="card-header bg-dark text-white">
    Editar Noticia
</div>

<div class="card-body">

<form method="POST" action="{{ route('admin.noticias.update',$noticia->id) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<input type="text" name="titulo" class="form-control mb-3" value="{{ $noticia->titulo }}">

<textarea name="descripcion" class="form-control mb-3">
{{ $noticia->descripcion }}
</textarea>

<input type="file" name="imagen" class="form-control mb-3">

<button class="btn btn-success">Actualizar</button>

</form>

</div>
</div>
</div>

@endsection