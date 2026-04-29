<!DOCTYPE html>
<html>

<head>

    <title>Panel Administrador</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background: #2c3e50;
            position: fixed;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 15px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #34495e;
        }

        .content {
            margin-left: 230px;
            padding: 30px;
        }

        .submenu {
            display: none;
            background: #34495e;
        }

        .submenu a {
            padding-left: 30px;
            font-size: 14px;
        }
    </style>

</head>

<body>

    <div class="sidebar">

        <h4 class="text-white text-center mt-3">ADMIN</h4>

        <a href="/admin">Dashboard</a>


        <a href="/admin/noticias">📰 Noticias</a

            <div class="sidebar">


        <!-- MENÚ DESPLEGABLE -->
        <a href="#" onclick="toggleMenu1('multiMenu1')">
            Menus ▾
        </a>

        <div id="multiMenu1" class="submenu">
            <a href="/admin/menus">- Nuevo Menú</a>
            <a href="/admin/submenus">- Submenu</a>
        </div>

        <!-- MENÚ DESPLEGABLE -->
        <a href="#" onclick="toggleDirectorio('multiDirectorio')">
            Directorio ▾
        </a>

        <div id="multiDirectorio" class="submenu">
            <a href="/admin/directorio">- Directorio</a>
            <a href="/admin/agencias">- Agencias</a>
            <a href="/admin/puestos">- Puestos</a>
        </div>


        <!-- MENÚ DESPLEGABLE -->
        <a href="#" onclick="toggleMenu('multiMenu')">
            Multimedia ▾
        </a>

        <div id="multiMenu" class="submenu">
            <a href="/admin/actividades">- Actividades</a>
            <a href="/admin/multimedia/create">- Multimedia</a>
            <a href="/admin/multimedia/">- Adm Multimedia</a>
        </div>


        <a href="/admin/puntos-servicio">Puntos de servicio</a>
        <a href="/logout">Cerrar sesión</a>

    </div>

    </div>

    <div class="content">

        @yield('contenido')


    </div>

    <script>
        function toggleMenu(id) {
            var menu = document.getElementById(id);

            if (menu.style.display === "block") {
                menu.style.display = "none";
            } else {
                menu.style.display = "block";
            }
        }

        function toggleMenu1(id) {
            var menu = document.getElementById(id);

            if (menu.style.display === "block") {
                menu.style.display = "none";
            } else {
                menu.style.display = "block";
            }
        }

        function toggleDirectorio(id) {
            var menu = document.getElementById(id);

            if (menu.style.display === "block") {
                menu.style.display = "none";
            } else {
                menu.style.display = "block";
            }
        }
    </script>

</body>

</html>