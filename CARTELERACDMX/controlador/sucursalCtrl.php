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
                    <li><a href="../vista/ADMIN/operaciones/sucursal.php?opcion=1">Registrar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/sucursal.php?opcion=2" name="opcion" value="2">Consultar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/sucursal.php?opcion=3" name="opcion" value="3">Listar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/sucursal.php?opcion=4" name="opcion" value="4">Modificar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/sucursal.php?opcion=5" name="opcion" value="5">Eliminar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="resultado-tabla">
            <?php
            include('../modelo/Sucursal.php');
            $sucursal = new Sucursal();

            switch ($_REQUEST['opcion']) {
                case 1:
                    $sucursal->inicializar($_REQUEST['nombre']);
                    $sucursal->ingresarSucursal();
                    break;
                case 2:
                    $sucursal->consultarSucursal($_REQUEST['id']);
                    break;
                case 3:
                    $sucursal->enlistarSucursales();
                    break;
                case 4:
                    $sucursal->modificarSucursal($_REQUEST['id']);
                    break;
                case 5:
                    $sucursal->borrarSucursal($_REQUEST['id']);
                    break;
                case 6:
                    $sucursal->actualizarSucursal($_REQUEST['id'], $_REQUEST['nombre'], $_REQUEST['idBuscado']);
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
