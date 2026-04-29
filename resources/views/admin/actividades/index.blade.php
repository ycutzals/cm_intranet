@extends('admin.layout')

@section('contenido')

<div class="container mt-4">
    <h2 class="mb-4">Listado de Actividades</h2>

    <!-- BOTÓN NUEVO -->
    <a href="{{ route('admin.actividades.create') }}" class="btn btn-primary mb-3">
        + Nueva Actividad
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th width="220">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($actividades as $actividad)
                <tr>
                    <td>{{ $actividad->id }}</td>
                    <td>{{ $actividad->nombre }}</td>
                    <td>{{ $actividad->descripcion }}</td>
                    <td>

                        <!-- VER -->
                        <a href="{{ route('admin.actividades.show', $actividad->id) }}" class="btn btn-info btn-sm">
                            Ver
                        </a>

                        <!-- EDITAR -->
                        <a href="{{ route('admin.actividades.edit', $actividad->id) }}" class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <!-- ELIMINAR -->
                        <form action="{{ route('admin.actividades.destroy', $actividad->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta actividad?')">
                                Eliminar
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No hay actividades registradas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection