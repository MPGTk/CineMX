<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartelera CDMX</title>
    <link rel="icon" href="img/Cabecera/cabecera.png" type="image/png" sizes="16x16"> 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/Estilos.css">
    <script src="https://kit.fontawesome.com/d87c8b63ce.js" crossorigin="anonymous"></script>
</head>
<body>
    <?php
        include("includes/header.php")
    ?>

    <main class="contenido-principal">
        <section class="contenedor descripcion-product">
            

            <?php
                include('../modelo/Pelicula.php');
                $pelicula=new Pelicula();
                $pelicula->mostrarDescripcionPelicula($_REQUEST['id'], $_REQUEST['token']);

            ?>
        </section>
    </main>

    <?php
        include("includes/footer.php")
    ?>    
</body>
</html>