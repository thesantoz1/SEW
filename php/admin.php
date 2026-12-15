<?php
//Declarar el uso estricto de tipos
declare(strict_types=1);
//Cargar controladorClasificaciones.php
require_once 'controladorAdmin.php';
//Crear instancia de la clase ControladorClasificaciones
$controlador = new ControladorAdmin();
//Invocar al metodo para obtener el contenido completo que se incorpora a <main> de Clasificaciones
$contenidoMain = $controlador->obtenerContenidoMain();
?>

<!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LaVuelta2026: Administración</title>

    
    <meta name="author" content="Santiago Jose Araque Velez">
    <meta name="description" content="Documento de inicio de sesion de administrador
     del proyecto LaVuelta2026"> 
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- COMPROBAR 
          ENLACES -->
    <link rel="icon" href="../multimedia/favicon.ico">
    <link rel="stylesheet" type="text/css" href="../estilo/estilo.css">
    <link rel="stylesheet" type="text/css" href="../estilo/layout.css">

    <script src="../js/buscador.js" defer></script>
    <script src="../js/menu.js" defer></script>
</head>

<body>

<header>
        <h1> <a href="index.html">LaVuelta2026</a> </h1>
        <button type="button" aria-label="Abrir menu de navegacion" aria-expanded="false">☰</button>
        <nav>
            <a href="../index.html" title="Pagina principal de la etapa 19 de LaVuelta2026">Inicio</a>
            <a href="../ciclista.html" title="Pagina del ciclista especifico de LaVuelta2026">Ciclista</a>
            <a href="../equipo.html" title="Pagina del equipo del ciclista especifico de  LaVuelta2026">Equipo</a>
            <a href="../etapa.html" title="Pagina con detalles de la etapa 19 de LaVuelta2026">Etapa</a>
            <a href="meteorologia.html"
                title="Pagina principal de la meteorologia etapa 19 de LaVuelta2026">Meteorologia</a>
            <a href="../clasificaciones.php"
                title="Pagina principal de la clasificaciones de la etapa 19 de LaVuelta2026">Clasificaciones</a>
            <a href="../juegos.html" aria-current="page"
                title="Pagina sobre preguntas interactivas la etapa 19 de LaVuelta2026">Juegos</a>
            <a href="../ayuda.html" title="Ayuda sobre la pagina de la etapa 19 de LaVuelta2026">Ayuda</a>
        </nav>
    </header>


<nav aria-label="migas">
    <nav aria-label="migas">
        <ol>
            <li>
                <a href="../index.html">Inicio</a>
            </li>

            <li>&gt;&gt;</li>

            <li>Admin</li>

        </ol>
    </nav>

</nav>
<div>
    <!--AÑADIR el contenedor anónimo Herramientas
    que contiene Buscador y Admin 
    
    AJUSTAR la ruta de los enlaces  
    INCORPORAR aria-current="page" en el enlace Admin-->
     <div>
        <search aria-label="Buscador">
            <label for="busqueda">
                <img src="../multimedia/buscador.png" alt="icono lupa" />
            </label>
            <input type="search" id="busqueda" aria-label="Buscar" placeholder="Buscar..." />
        </search>

        <a href="php/admin.php" title="Iniciar sesion admin" aria-current="page">
            <img src="../multimedia/admin.png" alt="Icono de usuario" width="16" height="16"/>
            Admin
        </a>
    </div>

</div>

<main>
    <!--Muestra el resultado obtenido de la invocación del método obtenerContenidoMain() de la Clase ControladorClasificaciones-->
    <?=$contenidoMain?>
</main>

<footer>
     <p>Santiago Jose Araque Velez</p>
        <address>
            <a href="mailto:UO305904@uniovi.es"> UO305904@uniovi.es</a>
        </address>
</footer>

</body>
</html>
