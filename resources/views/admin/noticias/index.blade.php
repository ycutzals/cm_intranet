@extends('admin.layout')

@section('contenido')

<div class="container mt-4">

<a href="{{ route('admin.noticias.create') }}" class="btn btn-primary mb-3">
    + Nueva Noticia
</a>

<table class="table table-bordered">

<thead>
<tr>
    <th>Título</th>
    <th>Imagen</th>
    <th>Acciones</th>
</tr>
</thead>

<tbody>

@foreach($noticias as $n)
<tr>
    <td>{{ $n->titulo }}</td>

    <td>
        @if($n->imagen)
            <img src="{{ asset('storage/'.$n->imagen) }}" width="80">
        @endif
    </td>

    <td>
        <a href="{{ route('admin.noticias.edit',$n->id) }}" class="btn btn-warning btn-sm">Editar</a>

        <form action="{{ route('admin.noticias.destroy',$n->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Eliminar</button>
        </form>
    </td>
</tr>
@endforeach

</tbody>

</table>

</div>

@endsection