<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartelera CDMX</title>
    <link rel="icon" href="../vista/img/Cabecera/cabecera.png" type="image/png" sizes="16x16">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../vista/css/Estilos.css">
    <script src="https://kit.fontawesome.com/d87c8b63ce.js" crossorigin="anonymous"></script>
</head>

<body>

    <header class="cabecera" id="inicio">

        <div class="contenedor-logo">
            <a href="../vista/ADMIN/indexEmpleado.php"><img src="../vista/img/Cabecera/Logo.png" alt=""></a>
        </div>

        <div class="contenedor-navegacion">
            <nav class="navegacion">
                <i class="fa-solid fa-bars"></i>
                <ul class="menu">
                    <li><a href="../vista/ADMIN/indexEmpleado.php">Inicio</a></li>
                    <li><a href="../vista/ADMIN/operaciones/pelicula.php?opcion=1">Registrar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/pelicula.php?opcion=2" name="opcion" value="2">Consultar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/pelicula.php?opcion=3" name="opcion" value="3">Listar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/pelicula.php?opcion=4" name="opcion" value="4">Modificar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/pelicula.php?opcion=5" name="opcion" value="5">Eliminar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="resultado-tabla">
            <?php
            include('../modelo/Pelicula.php');
            $pelicula = new Pelicula();

            switch ($_REQUEST['opcion']) {
                case 1:
                    // Alta de película
                    $titulo = $_POST['titulo'];
                    $clasificacion = $_POST['clasificacion'];
                    $genero = $_POST['genero'];
                    $idioma = $_POST['idioma'];
                    $duracion = $_POST['duracion'];
                    $sinopsis = $_POST['sinopsis'];
                    $estado = $_POST['estado'];

                    // Manejar la carga de la imagen
                    $imagen = addslashes(file_get_contents($_FILES['imagen']['tmp_name']));

                    $pelicula->inicializar($titulo, $clasificacion, $genero, $idioma, $duracion, $sinopsis, $imagen, $estado);
                    $pelicula->ingresarPelicula();
                    break;
                case 2:
                    $pelicula->consultarPelicula($_REQUEST['id']);
                    break;
                case 3:
                    $pelicula->enlistarPeliculas();
                    break;
                case 4:
                    $pelicula->modificarPelicula($_REQUEST['id']);
                    break;
                case 5:
                    $pelicula->borrarPelicula($_REQUEST['id']);
                    break;
                case 6:
                    $pelicula->actualizarPelicula(
                        $_REQUEST['id'],
                        $_REQUEST['titulo'],
                        $_REQUEST['clasificacion'],
                        $_REQUEST['genero'],
                        $_REQUEST['idioma'],
                        $_REQUEST['duracion'],
                        $_REQUEST['sinopsis'],
                        addslashes(file_get_contents($_FILES['imagen']['tmp_name'])),
                        $_REQUEST['estado'],
                        $_REQUEST['idBuscado']
                    );
                    break;
            }
            ?>
        </div>
    </main>

    <?php
    include("../vista/includes/footer.php");
    ?>
</body>

</html>