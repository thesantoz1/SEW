<?php

declare(strict_types=1);
require_once __DIR__ . '/php/controladorClasificaciones.php';

$controlador = new ControladorClasificaciones();

$contenidoMain = $controlador-> obtenerContenidoMain();

?>
<!DOCTYPE HTML>

<html lang="es">

<head>
    <!-- Datos que describen el documento -->
    <meta charset="UTF-8" />
    <title>LaVuelta2026: Clasificaciones</title>

    <meta name="author" content="Santiago Jose Araque Velez" />
    <meta name="description" content="Documento de las clasificaciones del proyecto LaVuelta2026 " />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!--Enlace a las hojas de estilo-->
    <link rel="stylesheet" type="text/css" href="estilo/estilo.css" />
    <link rel="stylesheet" type="text/css" href="estilo/layout.css" />
    <link rel="icon" href="multimedia/favicon.ico" />
    <script src="js/menu.js" defer></script>
    <script src="js/buscador.js" defer></script>
</head>

<body>
    <!-- contenido de clasificaciones.html  -->
    <header>
        <h1> <a href="index.html">LaVuelta2026</a> </h1>
        <button type="button" aria-label="Abrir menu de navegacion" aria-expanded="false">☰</button>

        <nav>
            <a href="index.html" title="Pagina principal de la etapa 19 de LaVuelta2026">Inicio</a>
            <a href="ciclista.html" title="Pagina del ciclista especifico de LaVuelta2026">Ciclista</a>
            <a href="equipo.html" title="Pagina del equipo del ciclista especifico de  LaVuelta2026">Equipo</a>
            <a href="etapa.html" title="Pagina con detalles de la etapa 19 de LaVuelta2026">Etapa</a>
            <a href="meteorologia.html"
                title="Pagina principal de la meteorologia etapa 19 de LaVuelta2026">Meteorologia</a>
            <a href="clasificaciones.php" aria-current="page"
                title="Pagina principal de la clasificaciones de la etapa 19 de LaVuelta2026">Clasificaciones</a>
            <a href="juegos.html" title="Pagina sobre preguntas interactivas la etapa 19 de LaVuelta2026">Juegos</a>
            <a href="ayuda.html" title="Ayuda sobre la pagina de la etapa 19 de LaVuelta2026">Ayuda</a>
        </nav>
    </header>
   <!-- herramientas -->
    <div>
        <search aria-label="Buscador">
            <label for="busqueda">
                <img src="multimedia/buscador.png" alt="icono lupa" />
            </label>
            <input type="search" id="busqueda" aria-label="Buscar" placeholder="Buscar..." />
        </search>

        <a href="php/admin.php" title="Iniciar sesion admin">
            <img src="multimedia/admin.png" alt="Icono de usuario" width="16" height="16"/>
            Admin
        </a>
    </div>

    
    <nav aria-label="migas">
        <ol>
            <li>
                <a href="index.html">Inicio</a>
            </li>

            <li>&gt;&gt;</li>

            <li>Clasificaciones</li>

        </ol>
    </nav>
    <main>
        <h2>Clasificaciones</h2>
        <?= $contenidoMain ?>
    </main>


    <footer>
        <p>Santiago Jose Araque Velez</p>
        <address>
            <a href="mailto:UO305904@uniovi.es"> UO305904@uniovi.es</a>
        </address>
    </footer>
</body>

</html>