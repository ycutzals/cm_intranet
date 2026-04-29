@extends('admin.layout')

@section('contenido')

<div class="container py-4">
    <h2>📍 Puntos de Servicio (Admin)</h2>

    <a href="{{ route('admin.puntos-servicio.create') }}" class="btn btn-primary mb-3">
        + Nuevo Punto
    </a>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Dirección</th>
                <th>Descripción</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($puntos as $punto)
            <tr>

                {{-- Imagen --}}
                <td>
                    @if($punto->imagen)
                        <img src="{{ asset('storage/'.$punto->imagen) }}" width="80" class="rounded">
                    @else
                        <span class="text-muted">Sin imagen</span>
                    @endif
                </td>

                {{-- Nombre --}}
                <td>{{ $punto->nombre }}</td>

                {{-- Dirección --}}
                <td>{{ $punto->direccion }}</td>

                {{-- Descripción --}}
                <td>
                    {{ Str::limit($punto->descripcion, 50) }}
                </td>

                {{-- Teléfono --}}
                <td>{{ $punto->telefono }}</td>

                {{-- Acciones --}}
                <td>
                    <a href="{{ route('admin.puntos-servicio.edit', $punto->id) }}" 
                       class="btn btn-warning btn-sm">
                        Editar
                    </a>

                    <form action="{{ route('admin.puntos-servicio.destroy', $punto->id) }}" 
                          method="POST" 
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Eliminar este punto?')">
                            Eliminar
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection