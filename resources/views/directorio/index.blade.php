@extends('layouts.principal')
@section('clase_body', 'body-inicio')
@section('content')

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">📇 Directorio de Colaboradores</h3>

        <span class="badge bg-primary">
            {{ count($directorios) }} registros
        </span>
    </div>

    <!-- FILTROS -->
    <div class="card shadow border-0 mb-4"
        style="background: rgba(255,255,255,0.70); border-radius:12px;">
        <div class="card-body">

            <form method="GET" action="/directorio">

                <div class="row g-3 align-items-end">

                    <!-- BUSCAR -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Buscar</label>
                        <input type="text" name="nombre"
                            class="form-control"
                            placeholder="Nombre del colaborador..."
                            value="{{ request('nombre') }}">
                    </div>

                    <!-- AGENCIA -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Agencia</label>
                        <select name="agencia_id" class="form-select">
                            <option value="">Todas</option>

                            @foreach($agencias as $ag)
                            <option value="{{ $ag->id }}"
                                {{ request('agencia_id') == $ag->id ? 'selected' : '' }}>
                                {{ $ag->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- PUESTO -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Departamento</label>
                        <select name="puesto_id" class="form-select">
                            <option value="">Todos</option>

                            @foreach($puestos as $p)
                            <option value="{{ $p->id }}"
                                {{ request('puesto_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- BOTONES -->
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-primary"
                            style="background: linear-gradient(90deg, #017b36, #4752c4);">
                            🔍 Buscar
                        </button>

                        <a href="/directorio" class="btn btn-outline-secondary mt-2">
                            Limpiar
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- TABLA -->
    <div class="card shadow border-0"
        style="border-radius:12px; overflow:hidden;">

        <div class="card-header text-white"
            style="background: linear-gradient(90deg, #017b36, #4752c4);">

            <strong>Listado de Colaboradores</strong>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>👤 Nombre</th>
                        <th>ℹ️ Puesto</th>
                        <th>📱 Celular</th>
                        <th>☎️ Extensión</th>
                        <th>📧 Correo</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($directorios as $d)

                    <tr>
                        <!-- NOMBRE -->
                        <td class="fw-semibold">
                            {{ $d->nombre }}
                        </td>

                        <!-- INFORMACIÓN (AGENCIA + PUESTO) -->
                        <td>
                            {{ $d->informacion ?? '-' }}
                        </td>

                        <!-- CELULAR -->
                        <td>{{ $d->celular ?? '-' }}</td>

                        <!-- EXTENSION -->
                        <td>{{ $d->extension ?? '-' }}</td>

                        <!-- CORREO -->
                        <td>{{ $d->correo ?? '-' }}</td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            😕 No se encontraron resultados
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection