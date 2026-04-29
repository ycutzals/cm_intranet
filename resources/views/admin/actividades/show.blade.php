@extends('layout')

@section('content')

<div class="container">
    <h2>{{ $actividad->nombre }}</h2>
    <p>{{ $actividad->descripcion }}</p>

    <hr>

    <div class="row">
        @forelse($multimedia as $item)

            <div class="col-md-4 mb-3">
                <div class="card">

                    @if($item->tipo == 'foto')
                        <img src="{{ asset('storage/' . $item->archivo) }}" class="card-img-top">
                    @elseif($item->tipo == 'video')
                        <iframe width="100%" height="200"
                            src="{{ $item->url }}"
                            frameborder="0" allowfullscreen>
                        </iframe>
                    @endif

                    <div class="card-body">
                        <p>{{ $item->titulo }}</p>
                    </div>

                </div>
            </div>

        @empty
            <p>No hay multimedia para esta actividad</p>
        @endforelse
    </div>
</div>

@endsection