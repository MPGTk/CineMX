<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cartelera CDMX</title>
        <link rel="icon" href="../img/Cabecera/cabecera.png" type="image/png" sizes="16x16">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&display=swap" rel="stylesheet">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <link rel="stylesheet" href="../css/Estilos.css">
        <script src="https://kit.fontawesome.com/d87c8b63ce.js" crossorigin="anonymous"></script>
    </head>

    <body class="pagina-admin">

<header class="cabecera" id="inicio">
    <div class="contenedor-logo">
        <a href="indexEmpleado.php"><img src="../img/Cabecera/Logo.png" alt="Cartelera CDMX"></a>
    </div>

    <div class="contenedor-navegacion">
        <nav class="navegacion">
            <i class="fa-solid fa-bars"></i>
            <ul class="menu">
                <li><a href="indexEmpleado.php">Inicio</a></li>
                <li><a href="operaciones/pelicula.php">Películas</a></li>
                <li><a href="operaciones/genero.php">Géneros</a></li>
                <li><a href="operaciones/sala.php">Salas</a></li>
                <li><a href="operaciones/sucursal.php">Sucursales</a></li>
                <li><a href="inises_admin.php">Cerrar sesión</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="contenido-ADMIN">
    
        <h1>Bienvenido al menú de Empleado</h1>
    
</main>

<?php
include("../includes/footer.php");
?>

</body>

</html>