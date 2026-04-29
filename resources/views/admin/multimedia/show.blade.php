@extends('admin.layout')

@section('contenido')

<div class="container mt-4">

    <h2>{{ $multimedia->titulo }}</h2>

    <p><strong>Tipo:</strong> {{ $multimedia->tipo }}</p>

    <!-- IMAGEN -->
    @if($multimedia->archivo)
        <img src="{{ asset('storage/'.$multimedia->archivo) }}" width="300" class="mb-3">
    @endif

    <!-- VIDEO -->
    @if($multimedia->url)
        <iframe width="400" height="250" src="{{ $multimedia->url }}" frameborder="0" allowfullscreen></iframe>
    @endif

</div>

@endsection