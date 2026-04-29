<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Copecom es Micoope</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        /* estilo general */

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #0b3191;
            color: white;
        }

        /* fondo pantalla completa */

        .body-inicio {

            background-image: url('/imagenes/002.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;

        }

        /* capa oscura para mejorar visibilidad */

        .body-inicio::before {

            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            background: rgba(0, 0, 0, 0.45);

            z-index: -1;

        }

        /* barra navegación */

        .navbar-intranet {

            background: #1e1f22;

        }

        /* navbar transparente cuando es inicio */

        .body-inicio .navbar-intranet {

            background: transparent;

        }

        /* links del menu */

        .navbar-intranet .nav-link {

            color: white;
            font-weight: 500;

        }

        .navbar-intranet .nav-link:hover {

            color: #5865f2;

        }

        /* dropdown */

        .dropdown-menu {

            background: #2b2d31;
            border: none;

        }

        .dropdown-item {

            color: white;

        }

        .dropdown-item:hover {

            background: #404249;
            color: white;

        }

        /* contenido */

        .contenido {

            padding: 40px;

        }



        /* hero SECCION TEXTO IMAGEN INICIAL */

        .hero {

            height: 90vh;

            display: flex;

            flex-direction: column;

            justify-content: center;

            align-items: center;

            text-align: center;

        }

        .imagen-hero {

            max-width: 100%;

            height: auto;

            max-height: 400px;

        }

        /* seccion informacion ABAJO */

        /* HERO */

        .hero {

            height: 85vh;

            display: flex;

            flex-direction: column;

            justify-content: center;

            align-items: center;

            text-align: center;

        }

        .titulo-hero {

            font-size: 60px;
            font-weight: bold;

        }

        .subtitulo-hero {

            font-size: 22px;
            opacity: 0.9;

        }


        /* SECCION INFO Y TRANSPARECNCIA LETRA COPECOM*/

        .seccion-info {

            background: rgba(255, 255, 255, 0.70);

            color: #333;

            padding: 100px 20px;

            backdrop-filter: blur(5px);

        }

        .titulo-seccion {

            font-size: 40px;

            font-weight: bold;

            margin-bottom: 20px;

        }

        .descripcion-seccion {

            max-width: 800px;

            margin: auto;

            font-size: 18px;

            color: #555;

        }


        /* TARJETAS FLOTANTES INFO VALORES */

        .tarjeta-info {

            background: #f5f6f8;

            padding: 35px;

            border-radius: 12px;

            transition: 0.3s;

        }

        .tarjeta-info:hover {

            transform: translateY(-6px);

            box-shadow: 0px 12px 25px rgba(0, 0, 0, 0.15);

        }

        .tarjeta-info h4 {

            color: #5865f2;

            margin-bottom: 15px;

        }


        /* permitir superposición letras grandes inicio */
        .texto-fondo {

            position: absolute;

            left: 50%;

            transform: translateX(-50%);

            font-size: 220px;

            font-weight: 900;

            color: rgba(255, 255, 255, 0.60);

            white-space: nowrap;

            pointer-events: none;

            z-index: 0;

        }

        /* permitir superposición */

        .seccion-info {

            position: relative;

        }

        /* galeria 

}*/


        .card-glass {
            background: rgba(52, 96, 86, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card-glass:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .img-gallery {
            height: 200px;
            object-fit: cover;
            cursor: pointer;
            transition: 0.3s;
        }

        .img-gallery:hover {
            filter: brightness(0.8);
        }

        .play-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 40px;
            color: white;
            background: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            padding: 10px 15px;
            pointer-events: none;
        }
    </style>

</head>

<body class="@yield('clase_body')">


    @php

    $menus = \App\Models\Menu::with('submenus')->get();

    @endphp

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-intranet">

        <div class="container-fluid">

            <a class="navbar-brand text-white fw-bold">
                COPECOM ES MICOOPE
            </a>


            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Inicio</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('/directorio') }}" class="nav-link">
                            Directorio
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('multimedia.usuario') }}" class="nav-link">
                            Multimedia
                        </a>
                    </li>



                    @foreach($menus as $menu)

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            {{ $menu->nombre }}
                        </a>

                        <ul class="dropdown-menu">

                            @foreach($menu->submenus as $submenu)

                            <li>
                                <a class="dropdown-item"
                                    href="{{ $submenu->url }}"
                                    @if($submenu->nueva_pestana) target="_blank" @endif>
                                    {{ $submenu->nombre }}
                                </a>
                            </li>

                            @endforeach

                        </ul>

                    </li>


                    @endforeach


                </ul>
                
            </div>

        </div>

    </nav>

    <!-- CONTENIDO -->

    <div class="contenido">

        @yield('content')
        @yield('contenido')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')


    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>

</html>