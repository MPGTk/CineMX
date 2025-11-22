<main class="contenido-principal">

    <section class="contenedor top-productos">

        <h1 class="titulo1">Estrenos</h1>

        <div class="contenedor-productos">

            <?php
                include('../modelo/Pelicula.php');
                $pelicula=new Pelicula();
                $pelicula->mostrarPeliculas(1);
            ?>

        </div>

    </section>

</main>