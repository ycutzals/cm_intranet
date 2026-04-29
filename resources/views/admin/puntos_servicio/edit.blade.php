@extends('admin.layout')

@section('contenido')

<div class="container py-4">

    <h2 class="mb-4 fw-bold">
        ✏️ Editar Punto de Servicio
    </h2>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('admin.puntos-servicio.update', $punto) }}" method="POST" enctype="multipart/form-data">
                
                @csrf
                @method('PUT')

                {{-- Nombre --}}
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control"
                        value="{{ old('nombre', $punto->nombre) }}" required>
                </div>

                {{-- Dirección --}}
                <div class="mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion" class="form-control"
                        value="{{ old('direccion', $punto->direccion) }}">
                </div>

                {{-- Teléfono --}}
                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control"
                        value="{{ old('telefono', $punto->telefono) }}">
                </div>

                {{-- Descripción --}}
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $punto->descripcion) }}</textarea>
                </div>

                {{-- Imagen actual --}}
                @if($punto->imagen)
                <div class="mb-3">
                    <label class="form-label">Imagen actual</label><br>
                    <img src="{{ asset('storage/'.$punto->imagen) }}" width="200" class="rounded">
                </div>
                @endif

                {{-- Nueva imagen --}}
                <div class="mb-3">
                    <label class="form-label">Cambiar Imagen</label>
                    <input type="file" name="imagen" class="form-control">
                </div>

                {{-- Botones --}}
                <div class="d-flex justify-content-between">

                    <a href="{{ route('admin.puntos-servicio.index') }}" class="btn btn-secondary">
                        ⬅ Volver
                    </a>

                    <button type="submit" class="btn btn-primary">
                        💾 Actualizar
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection