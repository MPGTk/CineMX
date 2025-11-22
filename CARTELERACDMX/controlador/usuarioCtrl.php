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
            <a href="../vista/ADMIN/indexADMIN.php"><img src="../vista/img/Cabecera/Logo.png" alt=""></a>
        </div>

        <div class="contenedor-navegacion">
            <nav class="navegacion">
                <i class="fa-solid fa-bars"></i>
                <ul class="menu">
                    <li><a href="../vista/ADMIN/indexADMIN.php">Inicio</a></li>
                    <li><a href="../vista/ADMIN/operaciones/usuario.php?opcion=1">Registrar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/usuario.php?opcion=2" name="opcion" value="2">Consultar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/usuario.php?opcion=3" name="opcion" value="3">Listar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/usuario.php?opcion=4" name="opcion" value="4">Modificar</a></li>
                    <li><a href="../vista/ADMIN/operaciones/usuario.php?opcion=5" name="opcion" value="5">Eliminar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="resultado-tabla">
            <?php
            include('../modelo/Usuario.php');
            $usuario = new Usuario();
            switch ($_REQUEST['opcion']) {
                case 1:
                    $username = $_POST['username'];
                    $dominioID = $_POST['dominio'];
                    $password = $_POST['password'];
                    $role = $_POST['role'];

                    // Lista de dominios permitidos 
                    $dominiosPermitidos = [1, 2, 3, 4];

                    // Verifica si el dominio es válido 
                    if (!in_array($dominioID, $dominiosPermitidos)) {
                        echo '<div class="mensaje-error">Error: Dominio no válido.</div>';
                        break;
                    }

                    // Lista de roles permitidos 
                    $rolesPermitidos = [1, 2];

                    // Verifica si el rol es válido 
                    if (!in_array($role, $rolesPermitidos)) {
                        echo '<div class="mensaje-error">Error: Rol no válido.</div>';
                        break;
                    }

                    // Verifica que el password no esté vacío
                    if (empty($password)) {
                        echo '<div class="mensaje-error">Error: La contraseña no puede estar vacía.</div>';
                        break;
                    }

                    // Realiza la inserción del usuario
                    $usuario->inicializar($username, $password, $role, $dominioID);
                    $usuario->ingresarUsuario();
                    break;



                case 2:
                    $usuario->consultarUsuario($_REQUEST['id']);
                    break;
                case 3:
                    $usuario->enlistarUsuarios();
                    break;
                case 4:
                    $usuario->modificarUsuario($_REQUEST['id']);
                    break;
                case 5:
                    $usuario->borrarUsuario($_REQUEST['id']);
                    break;
                case 6:
                    $username = $_REQUEST['username'];
                    $dominio = $_REQUEST['dominio'];
                    $usuario->actualizarUsuario($_REQUEST['id'], $username, $_REQUEST['password'], $_REQUEST['role'], $_REQUEST['dominio'], $_REQUEST['idBuscado']);
                    break;
                case 7: // Opción específica para inicio de sesión
                    $username = $_POST['usuario'];
                    $password = $_POST['contrasena'];

                    // Validar inicio de sesión
                    $usuario->inicializar($username, $password, null, null); 
                    $usuario->validarInicioSesion();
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