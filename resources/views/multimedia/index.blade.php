@extends('layouts.principal')
@section('clase_body','body-inicio')

@section('content')


<style>
    .album-card {
        position: relative;
        cursor: pointer;
        border-radius: 12px;
        overflow: hidden;
    }

    .album-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: 0.3s;
    }

    .album-card:hover img {
        transform: scale(1.1);
    }

    .album-card .overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: 0.3s;
    }

    .album-card:hover .overlay {
        opacity: 1;
    }
</style>

<div class="container py-4">

    <h2 class="mb-4 text-white">🎬 Multimedia por Actividad</h2>

    <div class="row g-4">

        @foreach($actividades as $index => $actividad)

            @if($actividad->multimedia->count() > 0)

                @php
                    $portada = $actividad->multimedia->first();
                @endphp

                <div class="col-md-3">
                    <div class="album-card"
                        onclick="abrirAlbum({{ $index }})">

                        <img src="{{ asset('storage/'.$portada->archivo) }}">

                        <div class="overlay">
                            <h6>{{ $actividad->nombre }}</h6>
                            <small>{{ $actividad->multimedia->count() }} archivos</small>
                        </div>

                    </div>
                </div>

            @endif

        @endforeach

    </div>

</div>

<!-- MODAL -->
<div class="modal fade" id="modalAlbum" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-black text-white border-0">

            <div class="modal-body text-center position-relative">

                <button class="position-absolute top-50 start-0 translate-middle-y border-0"
    style="background: rgba(0,0,0,0.5); 
           color: white; 
           width: 60px; 
           height: 80px; 
           font-size: 28px;"
    onclick="anterior()">
    ❮
</button>

                <div id="contenedorMedia">

    <!-- IMAGEN -->
    <img id="imgViewer" class="img-fluid d-none" style="max-height:90vh;">

    <!-- VIDEO -->
    <video id="videoViewer" class="w-100 d-none" style="max-height:90vh;" controls>
        <source id="videoSource" src="" type="video/mp4">
    </video>

    <!-- IFRAME -->
    <div id="iframeContainer" class="d-none"></div>

</div>

                <button class="position-absolute top-50 end-0 translate-middle-y border-0"
    style="background: rgba(0,0,0,0.5); color:white; width:60px; height:80px; font-size:24px;"
    onclick="siguiente()">
    ❯
</button>

                <div class="mt-3">
                    <h5 id="tituloImagen"></h5>
                    <small id="contadorImagen"></small>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
let albumes = [];
let albumActual = 0;
let indexActual = 0;

// 🔥 DATOS DESDE LARAVEL
@foreach($actividades as $actividad)
albumes.push([


    @foreach($actividad->multimedia as $item)
    {
        src: "{{ $item->archivo ? asset('storage/'.$item->archivo) : '' }}",
       //  titulo: @json($item->titulo),
        tipo: "{{ $item->tipo }}",
        //url: "{{ $item->url }}"
    },
    @endforeach
]);
@endforeach

function abrirAlbum(index) {
    console.log("CLICK OK", index);

    albumActual = index;
    indexActual = 0;

    let modalElement = document.getElementById('modalAlbum');
let modal = new bootstrap.Modal(modalElement);

modal.show();

// 🔥 ESPERAR A QUE EL MODAL ESTÉ VISIBLE
modalElement.addEventListener('shown.bs.modal', function () {
    mostrarMedia();
}, { once: true });
}

function mostrarMedia() {
    let item = albumes[albumActual][indexActual];

    let img = document.getElementById('imgViewer');
    let video = document.getElementById('videoViewer');
    let source = document.getElementById('videoSource');
    let iframe = document.getElementById('iframeContainer');

    // ocultar todo
    img.classList.add("d-none");
    video.classList.add("d-none");
    iframe.classList.add("d-none");
    iframe.innerHTML = "";

    // 🖼 FOTO
    if (item.tipo === 'foto') {
        img.src = item.src;
        img.classList.remove("d-none");
    }

    // 🎥 VIDEO
    else if (item.tipo === 'video') {
        source.src = item.src;

        video.load(); // 🔥 CLAVE
        video.classList.remove("d-none");
    }

    // 🌐 IFRAME
    else if (item.url) {
        iframe.innerHTML = `
            <div class="ratio ratio-16x9">
                <iframe src="${item.url}" allowfullscreen></iframe>
            </div>
        `;
        iframe.classList.remove("d-none");
    }

    // título
    document.getElementById('tituloImagen').innerText = item.titulo;

    // contador
    let total = albumes[albumActual].length;
    let actual = indexActual + 1;

    document.getElementById('contadorImagen').innerText = actual + " de " + total;
}

function siguiente() {
    indexActual++;
    if (indexActual >= albumes[albumActual].length) {
        indexActual = 0;
    }
    mostrarMedia();
}

function anterior() {
    indexActual--;
    if (indexActual < 0) {
        indexActual = albumes[albumActual].length - 1;
    }
    mostrarMedia();
}

// 🔥 HACER FUNCIONES GLOBALES
window.abrirAlbum = abrirAlbum;
window.siguiente = siguiente;
window.anterior = anterior;

</script>
@endsection