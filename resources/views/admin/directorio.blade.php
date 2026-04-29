@extends('admin.layout')

@section('contenido')

<div class="container mt-4">

    <h3 class="mb-4">📂 Administración de Directorio</h3>

    <!-- FORM -->
    <div class="card shadow-sm mb-4">

        <div class="card-header {{ isset($edit) ? 'bg-warning' : 'bg-primary' }} text-white">
            {{ isset($edit) ? 'Editar Colaborador' : 'Nuevo Colaborador' }}
        </div>

        <div class="card-body">

            <form method="POST" action="{{ isset($edit) ? '/admin/directorio/'.$edit->id : '/admin/directorio' }}">
                @csrf
                @if(isset($edit)) @method('PUT') @endif

                <!-- FILA 1 -->
                <div class="row mb-3">

                    <!-- AGENCIA -->
                    <div class="col-md-4">
                        <label>Agencia</label>
                        <select name="agencia_id" class="form-control" required>
                            <option value="">Seleccionar</option>

                            @foreach($agencias as $ag)
                            <option value="{{ $ag->id }}"
                                @if(isset($edit) && $edit->agencia_id == $ag->id) selected @endif>
                                {{ $ag->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- NOMBRE -->
                    <div class="col-md-4">
                        <label>Nombre</label>
                        <input class="form-control" name="nombre"
                            placeholder="Nombre del colaborador"
                            value="{{ $edit->nombre ?? '' }}" required>
                    </div>

                    <!-- PUESTO -->
                    <div class="col-md-4">
                        <label>Departamento</label>
                        <select name="puesto_id" class="form-control" required>
                            <option value="">Seleccionar</option>

                            @foreach($puestos as $p)
                            <option value="{{ $p->id }}"
                                @if(isset($edit) && $edit->puesto_id == $p->id) selected @endif>
                                {{ $p->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <!-- FILA 2 -->
                <div class="row mb-3">

                    <!-- CELULAR -->
                    <div class="col-md-3">
                        <label>Celular</label>
                        <input class="form-control" name="celular"
                            value="{{ $edit->celular ?? '' }}">
                    </div>

                    <!-- EXTENSIÓN -->
                    <div class="col-md-3">
                        <label>Extensión</label>
                        <input class="form-control" name="extension"
                            value="{{ $edit->extension ?? '' }}">
                    </div>

                    <!-- CORREO -->
                    <div class="col-md-6">
                        <label>Correo</label>
                        <input class="form-control" name="correo"
                            value="{{ $edit->correo ?? '' }}">
                    </div>

                    <!-- INFORMACIÓN -->
                    <div class="row md-3">
                        <div class="col-md-12">
                            <label>Puesto</label>
                            <textarea class="form-control" name="informacion" 
                                placeholder="Ej: horario, notas, observaciones...">{{ $edit->informacion ?? '' }}</textarea>
                        </div>
                    </div>

                </div>

                <!-- BOTONES -->
                <div class="d-flex gap-2">
                    <button class="btn btn-primary">
                        {{ isset($edit) ? 'Actualizar' : 'Guardar' }}
                    </button>

                    @if(isset($edit))
                    <a href="/admin/directorio" class="btn btn-secondary">Cancelar</a>
                    @endif
                </div>

            </form>

        </div>
    </div>

    <!-- TABLA -->
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            Listado de Colaboradores
        </div>

        <div class="card-body p-0">

            <table class="table table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Agencia</th>
                        <th>Puesto</th>
                        <th style="width: 20%">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($directorios as $d)

                    <tr>
                        <td><strong>{{ $d->nombre }}</strong></td>
                        <td>{{ $d->agencia->nombre ?? '' }}</td>
                        <td>{{ $d->puesto->nombre ?? '' }}</td>

                        <td>

                            <!-- EDITAR -->
                            <a href="/admin/directorio?edit={{ $d->id }}"
                                class="btn btn-warning btn-sm">
                                ✏️
                            </a>

                            <!-- ELIMINAR -->
                            <form method="POST"
                                action="/admin/directorio/{{ $d->id }}"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Eliminar este registro?')">
                                    🗑️
                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No hay registros
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection