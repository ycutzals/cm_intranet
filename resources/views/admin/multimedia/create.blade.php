@extends('admin.layout')

@section('contenido')

<div class="container mt-4">
    <div class="card shadow-lg border-0">
        
        <!-- Header -->
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">📁 Subir Multimedia</h5>
        </div>

        <!-- Body -->
        <div class="card-body">

            <form method="POST" action="/admin/multimedia" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <!-- Título -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" class="form-control" placeholder="Ingrese título">
                    </div>

                    <!-- Tipo -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-control">
                            <option value="foto">📷 Foto</option>
                            <option value="video">🎥 Video</option>
                        </select>
                    </div>

                    <!-- Actividad -->
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Actividad</label>
                        <select name="actividad_id" class="form-control" required>
                            <option value="">Seleccione una actividad</option>
                            @foreach(\App\Models\Actividad::all() as $actividad)
                                <option value="{{ $actividad->id }}">
                                    {{ $actividad->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Archivo -->
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Archivo</label>
                        <input type="file" name="archivos[]" multiple class="form-control">
                        <small class="text-muted">Puedes subir imagen o video</small>
                    </div>

                    <!-- URL -->
                    <div class="col-md-12 mb-3">
                        <label class="form-label">URL YouTube (opcional)</label>
                        <input type="text" name="url" class="form-control" placeholder="https://youtube.com/...">
                    </div>

                </div>

                <!-- Botones -->
                <div class="d-flex justify-content-end">
                    <a href="/admin/multimedia/create" class="btn btn-secondary me-2">
                        ⬅ Cancelar
                    </a>
                    <button class="btn btn-success">
                        💾 Guardar
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection