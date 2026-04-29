@extends('admin.layout')

@section('contenido')

<div class="container mt-4">

    <h3 class="mb-4">📂 Gestión de Submenús</h3>

    <!-- CARD FORM -->
    <div class="card shadow-sm mb-4">

        <div class="card-header {{ isset($submenuEdit) ? 'bg-warning' : 'bg-primary' }} text-white">
            {{ isset($submenuEdit) ? 'Editar Submenú' : 'Crear Submenú' }}
        </div>

        <div class="card-body">

            @if(isset($submenuEdit))

            <form method="POST" action="/admin/submenus/{{ $submenuEdit->id }}">
                @csrf
                @method('PUT')

                <div class="row mb-2">
                    <div class="col-md-4">
                        <select name="menu_id" class="form-control">
                            @foreach($menus as $menu)
                            <option value="{{ $menu->id }}"
                            @if($submenuEdit->menu_id == $menu->id) selected @endif>
                                {{ $menu->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <input class="form-control" name="nombre"
                        value="{{ $submenuEdit->nombre }}">
                    </div>

                    <div class="col-md-4">
                        <input class="form-control" name="url"
                        value="{{ $submenuEdit->url }}">
                    </div>
                </div>

                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox"
                    name="nueva_pestana"
                    @if($submenuEdit->nueva_pestana) checked @endif>

                    <label class="form-check-label">
                        Abrir en nueva pestaña
                    </label>
                </div>

                <button class="btn btn-warning">
                    ✏️ Actualizar
                </button>

                <a href="/admin/submenus" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

            @else

            <form method="POST" action="/admin/submenus">
                @csrf

                <div class="row mb-2">
                    <div class="col-md-4">
                        <select name="menu_id" class="form-control">
                            @foreach($menus as $menu)
                            <option value="{{ $menu->id }}">
                                {{ $menu->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <input class="form-control" name="nombre"
                        placeholder="Nombre del submenú">
                    </div>

                    <div class="col-md-4">
                        <input class="form-control" name="url"
                        placeholder="URL">
                    </div>
                </div>

                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox"
                    name="nueva_pestana">

                    <label class="form-check-label">
                        Abrir en nueva pestaña
                    </label>
                </div>

                <button class="btn btn-primary">
                    ➕ Guardar
                </button>

            </form>

            @endif

        </div>

    </div>

    <!-- TABLA -->
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            Listado de Submenús
        </div>

        <div class="card-body p-0">

            <table class="table table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Menú</th>
                        <th>Nombre</th>
                        <th>URL</th>
                        <th style="width: 25%">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($submenus as $item)

                <tr>
                    <td><strong>{{ $item->menu->nombre }}</strong></td>
                    <td>{{ $item->nombre }}</td>
                    <td>{{ $item->url }}</td>

                    <td>

                        <!-- EDITAR -->
                        <a href="/admin/submenus?edit={{ $item->id }}"
                        class="btn btn-warning btn-sm">
                            ✏️
                        </a>

                        <!-- ELIMINAR -->
                        <form action="/admin/submenus/{{ $item->id }}"
                        method="POST"
                        style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Eliminar este submenú?')">
                                🗑️
                            </button>
                        </form>

                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center text-muted">
                        No hay submenús registrados
                    </td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection