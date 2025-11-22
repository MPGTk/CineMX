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
            <a href="../indexADMIN.php"><img src="../../img/Cabecera/Logo.png" alt=""></a>
        </div>

        <div class="contenedor-navegacion">

            <nav class="navegacion">
                <i class="fa-solid fa-bars"></i>

                <ul class="menu">
                    <li><a href="../indexADMIN.php">Inicio</a></li>

                    <li>
                        <a href="usuario.php?opcion=1">Registrar</a>
                    </li>

                    <li>
                        <a href="usuario.php?opcion=2">Consultar</a>
                    </li>

                    <li>
                        <a href="usuario.php?opcion=3">Listar</a>
                    </li>

                    <li>
                        <a href="usuario.php?opcion=4">Modificar</a>
                    </li>

                    <li>
                        <a href="usuario.php?opcion=5">Eliminar</a>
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
                    include("../../../modelo/Usuario.php");
                    $usuario = new Usuario();
        ?>
                    <form action='../../../controlador/usuarioCtrl.php' method='post' class='formADMIN'>
                        <h2 class='titulo'>Alta de Usuario</h2>
                        <div class='form_container'>
                            <div class='form_group'>
                                <div>
                                    <div style='display: flex; margin-bottom: 15px;'>
                                        <input type='text' name='username' class='form_input' style='flex: 1;' placeholder='Nombre de usuario' required>
                                        <?php
                                        $usuario->llenarListaDominios(); // Agregado: Llena la lista de dominios
                                        ?>
                                    </div>
                                </div>

                                <label class='form_label'>Password: </label>
                                <input type='password' name='password' class='form_input' required>

                                <label class='form_label'>Role: </label>
                                <?php
                                $usuario->llenarListaRoles(); // Agregado: Llena la lista de roles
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
                    <form action='../../../controlador/usuarioCtrl.php' method="post" class='formADMIN'>
                        <h2 class="titulo">Consulta de Usuario</h2>
                        <div class="form_container">
                            <div class="form_group">
                                <label class="form_label">Ingrese el ID del usuario que desea consultar: </label>
                                <input type="number" name="id" class="form_input">
                            </div>
                            <input type="hidden" name="opcion" value="2">
                            <input type="submit" value="Confirmar" class="form_submit">
                        </div>
                    </form>

                <?php
                    break;

                case 3:
                ?>
                    <form action='../../../controlador/usuarioCtrl.php' method="post" class='formADMIN'>
                        <h2 class="titulo">Lista de Usuarios</h2>
                        <div class="form_container">
                            <input type="hidden" name="opcion" value="3">
                            <input type="submit" value="Mostrar lista de Usuarios" class="form_submit">
                        </div>
                    </form>
                <?php
                    break;

                case 4:
                ?>
                    <form action='../../../controlador/usuarioCtrl.php' method="post" class='formADMIN'>
                        <h2 class="titulo">Modificar Usuario</h2>
                        <div class="form_container">
                            <div class="form_group">
                                <label class="form_label">Ingrese el ID del usuario que desea modificar: </label>
                                <input type="number" name="id" class="form_input">
                            </div>
                            <input type="hidden" name="opcion" value="4">
                            <input type="submit" value="Confirmar" class="form_submit">
                        </div>
                    </form>

                <?php
                    break;

                case 5:
                ?>
                    <form action='../../../controlador/usuarioCtrl.php' method="post" class='formADMIN'>
                        <h2 class="titulo">Borrar Usuario</h2>
                        <div class="form_container">
                            <div class="form_group">
                                <label class="form_label">Ingrese el ID del usuario que desea borrar: </label>
                                <input type="number" name="id" class="form_input">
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