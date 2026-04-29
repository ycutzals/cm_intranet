@extends('admin.layout')

@section('contenido')

<div class="container mt-4">

    <h3 class="mb-4">💼 Administración de Puestos</h3>

    <!-- FORM -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            {{ $edit ? 'Editar puesto' : 'Crear nuevo puesto' }}
        </div>

        <div class="card-body">
            <form method="POST" action="{{ $edit ? '/admin/puestos/'.$edit->id : '/admin/puestos' }}">
                @csrf
                @if($edit) @method('PUT') @endif

                <div class="row">
                    <div class="col-md-9">
                        <input type="text" name="nombre"
                        value="{{ $edit->nombre ?? '' }}"
                        class="form-control"
                        placeholder="Nombre del puesto"
                        required>
                    </div>

                    <div class="col-md-3">
                        <button class="btn btn-success w-100">
                            {{ $edit ? 'Actualizar' : 'Crear' }}
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- TABLA -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Listado de Puestos
        </div>

        <div class="card-body p-0">

            <table class="table table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th style="width: 25%">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($puestos as $p)

                    <tr>
                        <td>{{ $p->id }}</td>
                        <td><strong>{{ $p->nombre }}</strong></td>

                        <td>
                            <a href="/admin/puestos?edit={{ $p->id }}"
                            class="btn btn-warning btn-sm">✏️</a>

                            <form action="/admin/puestos/{{ $p->id }}"
                            method="POST"
                            style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Eliminar este puesto?')">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No hay puestos registrados
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection