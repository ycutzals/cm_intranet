@extends('layouts.principal')

@section('clase_body','body-inicio')

@section('content')

@php use Illuminate\Support\Str; @endphp
@yield('contenido')

<!-- HERO INICIO-->
<div class="hero">

    <div class="container">
        <div class="row align-items-center">

            <!-- TEXTO IZQUIERDA -->
            <div class="col-md-6">
                <h1 class="titulo-hero">
                    Somos Diferentes, Nacimos Aquí
                </h1>

                <p class="subtitulo-hero">
                    Al cuidado de tus ahorros
                </p>
            </div>

            <!-- IMAGEN DERECHA -->
            <div class="col-md-6 text-center">

                <div id="carouselHero" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">

                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <img src="/imagenes/tc.png" class="imagen-hero">
                        </div>

                        <div class="carousel-item">
                            <img src="/imagenes/cm.png" class="imagen-hero">
                        </div>

                        <div class="carousel-item">
                            <img src="/imagenes/002.png" class="imagen-hero">
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</div>




<!-- 🔥 SECCIÓN NOTICIAS 
EFECTOS 
data-aos="fade-up"
data-aos="zoom-in"
data-aos="flip-left"
data-aos="fade-right" 

-->
<div class="seccion-noticias py-5">

    <div class="container">

        <h2 class="titulo-seccion text-center mb-4">
            Noticias Institucionales
        </h2>

        <div class="row">

            @foreach($noticias as $noticia)
            <div class="col-md-4 mb-4" data-aos="zoom-in">

                <div class="card shadow-lg border-0 h-100">

                    @if($noticia->imagen)
                    <img src="{{ asset('storage/'.$noticia->imagen) }}"
                        class="card-img-top"
                        style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $noticia->titulo }}
                        </h5>

                        <p class="card-text">
                            {{ Str::limit($noticia->descripcion, 200) }}
                        </p>

                    </div>

                    <div class="card-footer bg-white border-0">
                        <small class="text-muted">
                            {{ $noticia->created_at->format('d/m/Y') }}
                        </small>
                    </div>

                </div>

            </div>
            @endforeach

        </div>

    </div>

</div>


<!-- SOBRE LA INTRANET INFORMACION -->
<div class="seccion-info">

    <div class="container text-center">

        <h2 class="titulo-seccion">"Ser la Cooperativa de ahorro y crédito que mejora la calidad de vida de los asociados y las comunidades del departamento de Chimaltenango"</h2>

        <p class="descripcion-seccion">

        </p>

        <p class="descripcion-seccion">

        </p>

        <div class="row mt-5">

            <div class="col">
                <div class="tarjeta-info">
                    <h4>8</h4>
                    <p>Años</p>
                </div>
            </div>

            <div class="col">
                <div class="tarjeta-info">
                    <h4>13</h4>
                    <p>Agencias</p>
                </div>
            </div>

            <div class="col">
                <div class="tarjeta-info">
                    <h4>20</h4>
                    <p>Sistema Micoope</p>
                </div>
            </div>

            <div class="col">
                <div class="tarjeta-info">
                    <h4>85</h4>
                    <p>Mil Asociados</p>
                </div>
            </div>

            <div class="col">
                <div class="tarjeta-info">
                    <h4>Q 1,000</h4>
                    <p>Millones Activos</p>
                </div>
            </div>

        </div>

    </div>

</div>


<!-- TEXTO FONDO -->
<div class="texto-fondo">
    COPECOM
</div>

@endsection