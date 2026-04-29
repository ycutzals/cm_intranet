@extends('admin.layout')
@section('contenido')

<div class="container py-5">

    <h2 class="text-black mb-4">⚙️ Administración Multimedia</h2>

    <a href="/admin/multimedia/create" class="btn btn-success mb-3">
        + Nuevo
    </a>

    <div class="card card-glass p-3">

        <table class="table text-white">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>
                @foreach($multimedias as $item)
                <tr>
                    <td>{{ $item->titulo }}</td>
                    <td>{{ $item->tipo }}</td>
                    <td>
                        <form method="POST" action="/admin/multimedia/{{ $item->id }}">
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

</div>

@endsection