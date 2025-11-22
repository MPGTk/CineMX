<!DOCTYPE html>
<html lang="es">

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

<body>
<main class="inises-ADMIN">
    <div class="formulario-inicio-sesion">
        <h2>Iniciar Sesión</h2>
        <?php
        // Verificar si hay un parámetro de error
        if (isset($_GET['error']) && $_GET['error'] == 1) {
            echo '<div class="mensaje-error">Usuario o contraseña incorrectos</div>';
        }
        ?>
        <form action='../../controlador/usuarioCtrl.php' method='post'>
            <div class="campo">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" placeholder="Ingrese su usuario" required>
            </div>
            <div class="campo">
                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" placeholder="Ingrese su contraseña" required>
            </div>
            <button type="submit" class="boton-iniciar-sesion">Iniciar Sesión</button>
            <input type="hidden" name="opcion" value="7">
        </form>
    </div>
</main>

</body>

</html>