@extends('admin.layout')

@section('contenido')

<div class="container mt-4">

    <h3 class="mb-4">📂 Administración de Menús</h3>

    <!-- CARD FORM -->
    <div class="card shadow-sm mb-4">

    <div class="card-header {{ isset($menuEdit) ? 'bg-warning' : 'bg-primary' }} text-white">
        {{ isset($menuEdit) ? 'Editar menú' : 'Crear nuevo menú' }}
    </div>

    <div class="card-body">

        @if(isset($menuEdit))

        <form method="POST" action="/admin/menus/{{ $menuEdit->id }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-9">
                    <input type="text" name="nombre"
                    class="form-control"
                    value="{{ $menuEdit->nombre }}">
                </div>

                <div class="col-md-3">
                    <button class="btn btn-warning w-100">
                        ✏️ Actualizar
                    </button>
                </div>
            </div>

            <a href="/admin/menus" class="btn btn-secondary mt-2">
                Cancelar
            </a>

        </form>

        @else

        <form method="POST" action="/admin/menus">
            @csrf

            <div class="row">
                <div class="col-md-9">
                    <input type="text" name="nombre"
                    class="form-control"
                    placeholder="Ej: Recursos Humanos, Operativo, etc">
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">
                        ➕ Crear
                    </button>
                </div>
            </div>

        </form>

        @endif

    </div>

</div>

    <!-- TABLA -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Listado de Menús
        </div>

        <div class="card-body p-0">

            <table class="table table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th style="width: 10%">ID</th>
                        <th>Nombre</th>
                        <th style="width: 25%">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($menus as $menu)

                    <tr>
                        <td>{{ $menu->id }}</td>

                        <td>
                            <strong>{{ $menu->nombre }}</strong>
                        </td>

                        <td>

                            <!-- EDITAR -->
                            <a href="/admin/menus?edit={{ $menu->id }}"
                            class="btn btn-warning btn-sm">
                                ✏️ Editar
                            </a>

                            <!-- ELIMINAR -->
                            <form action="/admin/menus/{{ $menu->id }}"
                            method="POST"
                            style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Eliminar este menú?')">
                                    🗑️
                                </button>
                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No hay menús registrados
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection