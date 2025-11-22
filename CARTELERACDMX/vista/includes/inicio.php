<section class="contenedor carrusel-img">

    <div class="carrusel" id="carrusel">
    <div class="carrusel-seccion">
        <a href="#"><img src="img/Carrusel/imagen1.jpg" alt="" class="carrusel-imagenes"></a>
    </div>
    <div class="carrusel-seccion">
        <a href="#"><img src="img/Carrusel/imagen2.jpg" alt="" class="carrusel-imagenes"></a>
    </div>
    <div class="carrusel-seccion">
        <a href="#"><img src="img/Carrusel/imagen3.jpg" alt="" class="carrusel-imagenes"></a>
    </div>
    <div class="carrusel-seccion">
        <a href="#"><img src="img/Carrusel/imagen4.jpeg" alt="" class="carrusel-imagenes"></a>
    </div>  
    <div class="carrusel-seccion">
        <a href="#"><img src="img/Carrusel/imagen5.jpeg" alt="" class="carrusel-imagenes"></a>
    </div>  
     
    </div>
    <div class="carrusel-btn btn-der" id="btn-der"><i class="fa-solid fa-chevron-right"></i></div>
    <div class="carrusel-btn btn-izq" id="btn-izq"><i class="fa-solid fa-chevron-left"></i></div>
</section>

<main class="contenido-principal">


    <!-- <section class="contenedor top-deptos">
        <h1 class="titulo1">¿QUÉ TE GUSTARÍA REGALAR(TE)?</h1>
        <div class="contenedor-deptos">
            <div class="tarjetas-deptos depto-flores">
                <p>Flores</p>
                <a href="index.php?pagina=flores" class="ver">Ver más</a>
            </div>
            <div class="tarjetas-deptos depto-arreglos">
                <p>Arreglos</p>
                <a href="index.php?pagina=arreglos" class="ver">Ver más</a>
            </div>
            <div class="tarjetas-deptos depto-plantas">
                <p>Plantas</p>
                <a href="index.php?pagina=plantas" class="ver">Ver más</a>
            </div>
        </div>  

    </section> -->

    <section class="contenedor top-productos">

        <h1 class="titulo1">ESTRENOS</h1>

        <div class="contenedor-productos">

        <?php
                include('../modelo/Pelicula.php');
                $pelicula=new Pelicula();
                $pelicula->mostrarPeliculas(1);
            ?>
        

        </div>

    </section>

    <section class="contenedor top-ofertas">

        <h1 class="titulo1">PRÓXIMAMENTE</h1>

        <div class="contenedor-productos">

            
        
        </div>

    </section>

    <section class="contenedor top-temporada" id="temporada">

        <h1 class="titulo1">PREVENTA</h1>

        <div class="contenedor-productos">

            
        
        </div>

    </section>

</main>