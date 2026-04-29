@extends('layouts.principal')

@section('clase_body', 'body-inicio')

@section('contenido')

<div class="container py-5">

    <h2 class="text-center mb-5 fw-bold">
        📍 Puntos de Servicio
    </h2>

    <div class="row">

        @forelse($puntos as $punto)
        <div class="col-md-4 mb-4">

            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

                {{-- Imagen --}}
                @if(!empty($punto->imagen) && file_exists(public_path('storage/'.$punto->imagen)))
                    <img 
                        src="{{ asset('storage/'.$punto->imagen) }}" 
                        class="w-100"
                        style="height: 200px; object-fit: cover;"
                    >
                @else
                    {{-- Imagen por defecto --}}
                    <img 
                        src="https://via.placeholder.com/400x200?text=Sin+Imagen" 
                        class="w-100"
                        style="height: 200px; object-fit: cover;"
                    >
                @endif

                {{-- Contenido --}}
                <div class="card-body">

                    {{-- Nombre --}}
                    <h5 class="fw-bold mb-2">
                        {{ $punto->nombre ?? 'Sin nombre' }}
                    </h5>

                    {{-- Dirección --}}
                    <p class="text-muted mb-2">
                        📍 {{ $punto->direccion ?? 'Sin dirección' }}
                    </p>

                    {{-- Descripción --}}
                    @if(!empty($punto->descripcion))
                    <p class="small text-secondary">
                        {{ $punto->descripcion }}
                    </p>
                    @endif

                    {{-- Teléfono --}}
                    @if(!empty($punto->telefono))
                    <p class="mb-2">
                        <strong>📞 Tel:</strong> 
                        <a href="tel:{{ $punto->telefono }}">
                            {{ $punto->telefono }}
                        </a>
                    </p>
                    @endif

                </div>

            </div>

        </div>
        @empty

        <div class="col-12 text-center">
            <p class="text-muted">No hay puntos de servicio disponibles</p>
        </div>

        @endforelse

    </div>

</div>

@endsection