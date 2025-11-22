<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartelera CDMX</title>
    <link rel="icon" href="../../img/Cabecera/cabecera.png" type="image/png" sizes="16x16">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../../css/Estilos.css">
    <script src="https://kit.fontawesome.com/d87c8b63ce.js" crossorigin="anonymous"></script>
</head>

<body>
    <header class="cabecera" id="inicio">

        <div class="contenedor-logo">
            <a href="../indexEmpleado.php"><img src="../../img/Cabecera/Logo.png" alt=""></a>
        </div>

        <div class="contenedor-navegacion">

            <nav class="navegacion">
                <i class="fa-solid fa-bars"></i>

                <ul class="menu">
                    <li><a href="../indexEmpleado.php">Inicio</a></li>

                    <li>
                        <a href="pelicula.php?opcion=1">Registrar</a>
                    </li>

                    <li>
                        <a href="pelicula.php?opcion=2">Consultar</a>
                    </li>

                    <li>
                        <a href="pelicula.php?opcion=3">Listar</a>
                    </li>

                    <li>
                        <a href="pelicula.php?opcion=4">Modificar</a>
                    </li>

                    <li>
                        <a href="pelicula.php?opcion=5">Eliminar</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>

        <?php
        if (isset($_REQUEST['opcion'])) {
            switch ($_REQUEST['opcion']) {
                case 1:
                    include("../../../modelo/Pelicula.php");
                    $pelicula = new Pelicula();
        ?>
                    <form action='../../../controlador/peliculaCtrl.php' method='post' class='formADMIN' enctype='multipart/form-data'>
                        <h2 class='titulo'>Alta de Película</h2>
                        <div class='form_container'>
                            <div class='form_group'>
                                <label class='form_label'>Título: </label>
                                <input type='text' name='titulo' class='form_input' required>

                                <label class='form_label'>Clasificación: </label>
                                <?php
                                    $pelicula->llenarListaClasificaciones(); // Función para llenar la lista de clasificaciones
                                ?>

                                <label class='form_label'>Género: </label>
                                <?php
                                    $pelicula->llenarListaGeneros(); // Función para llenar la lista de estados
                                ?>

                                <label class='form_label'>Idioma: </label>
                                <?php
                                    $pelicula->llenarListaIdiomas(); // Función para llenar la lista de idiomas
                                ?>

                                <label class='form_label'>Duración: </label>
                                <input type='number' name='duracion' class='form_input' placeholder='Ingrese la duración en minutos' required>

                                <label class='form_label'>Sinopsis: </label>
                                <textarea name='sinopsis' class='form_input' cols='30' rows='10' required></textarea>

                                <label class='form_label'>Imagen: </label>
                                <input type='file' name='imagen' class='form_input' required>

                                <label class='form_label'>Estado: </label>
                                <?php
                                    $pelicula->llenarListaEstados(); // Función para llenar la lista de estados
                                ?>

                            </div>
                            <input type='submit' value='Confirmar' class='form_submit'>
                            <input type='hidden' name='opcion' value='1'>
                        </div>
                    </form>
                <?php
                    break;

                case 2:
                ?>
                    <form action="../../../controlador/peliculaCtrl.php" method="post" class='formADMIN'>
                        <h2 class="titulo">Consulta de Película</h2>
                        <div class="form_container">
                            <div class="form_group">
                                <label class="form_label">Ingrese el ID de la película que desea consultar: </label>
                                <input type="number" name="id" class="form_input" required>
                            </div>
                            <input type="hidden" name="opcion" value="2">
                            <input type="submit" value="Confirmar" class="form_submit">
                        </div>
                    </form>

                <?php
                    break;

                case 3:
                ?>
                    <form action="../../../controlador/peliculaCtrl.php" method="post" class='formADMIN'>
                        <h2 class="titulo">Lista de Películas</h2>
                        <div class="form_container">
                            <input type="hidden" name="opcion" value="3">
                            <input type="submit" value="Mostrar lista de Películas" class="form_submit">
                        </div>
                    </form>
                <?php
                    break;

                case 4:
                ?>
                    <form action="../../../controlador/peliculaCtrl.php" method="post" class='formADMIN' enctype='multipart/form-data'>
                        <h2 class="titulo">Modificar Película</h2>
                        <div class="form_container">
                            <div class="form_group">
                                <label class="form_label">Ingrese el ID de la película que desea modificar: </label>
                                <input type="number" name="id" class="form_input" required>
                            </div>
                            <input type="hidden" name="opcion" value="4">
                            <input type="submit" value="Confirmar" class="form_submit">
                        </div>
                    </form>

                <?php
                    break;

                case 5:
                ?>
                    <form action="../../../controlador/peliculaCtrl.php" method="post" class='formADMIN'>
                        <h2 class="titulo">Borrar Película</h2>
                        <div class="form_container">
                            <div class="form_group">
                                <label class="form_label">Ingrese el ID de la película que desea borrar: </label>
                                <input type="number" name="id" class="form_input" required>
                            </div>
                            <input type="hidden" name="opcion" value="5">
                            <input type="submit" value="Confirmar" class="form_submit">
                        </div>
                    </form>
        <?php
                    break;
            }
        }
        ?>
    </main>



    <?php
    include("../../includes/footer.php");
    ?>
</body>

</html>