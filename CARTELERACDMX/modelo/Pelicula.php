<?php

include("config.php");

class Pelicula {
    
    private $titulo;
    private $clasificacion_id;
    private $genero_id;
    private $idioma_id;
    private $duracion;
    private $sinopsis;
    private $imagen;
    private $estado_id;

    public function inicializar($titulo, $clasificacion_id, $genero_id, $idioma_id, $duracion, $sinopsis, $imagen, $estado_id){
        $this->titulo = $titulo;
        $this->clasificacion_id = $clasificacion_id;
        $this->genero_id = $genero_id;
        $this->idioma_id = $idioma_id;
        $this->duracion = $duracion;
        $this->sinopsis = $sinopsis;
        $this->imagen = $imagen;
        $this->estado_id = $estado_id;
    }

    public function conectarBd(){
        $con = mysqli_connect("localhost", "u711130209_alexis", "Carros0192", "u711130209_cartelera");

        if (!$con) {
            die("Problemas con la conexión a la base de datos: " . mysqli_connect_error());
        }

        return $con;
    }

    public function cerrarBd(){
        mysqli_close($this->conectarBd());
    }

    public function ingresarPelicula() {
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM pelicula WHERE titulo = '$this->titulo' ") or
            die(mysqli_error($this->conectarBd()));
    
        if ($reg = mysqli_fetch_array($registros)) {
            echo '<div class="mensaje-error">Pelicula ya registrada en la base de datos</div>';
        } else {
    
            mysqli_query($this->conectarBd(), "INSERT INTO pelicula(titulo, clasificacion_id, genero_id, idioma_id, duracion, sinopsis, imagen, estado_id) VALUES ('$this->titulo', $this->clasificacion_id, $this->genero_id, $this->idioma_id, $this->duracion, '$this->sinopsis', '$this->imagen', $this->estado_id)") or
                die('<div class="mensaje-error">Problemas en el insert' . mysqli_error($this->conectarBd()) . '</div>');
    
            echo '<div class="mensaje-exito">Nueva película almacenada en la base de datos</div>';
        }
    }    

    public function enlistarPeliculas(){
        $consulta = "SELECT p.ID, p.titulo, c.nombre AS clasificacion, g.nombre AS genero, i.nombre AS idioma, p.duracion, p.sinopsis, p.imagen, e.nombre AS estado
                    FROM pelicula p
                    INNER JOIN clasificacion c ON p.clasificacion_id = c.ID
                    INNER JOIN genero g ON p.genero_id = g.ID
                    INNER JOIN idioma i ON p.idioma_id = i.ID
                    INNER JOIN estado e ON p.estado_id = e.ID";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        if (mysqli_num_rows($registros) > 0) {
            echo '<table class="listado">';
            echo '<tr><th>ID</th><th>Título</th><th>Clasificación</th><th>Género</th><th>Idioma</th><th>Duración</th><th>Sinopsis</th><th>Imagen</th><th>Estado</th></tr>';
    
            while ($reg = mysqli_fetch_array($registros)) {
                echo '<tr><td>' . $reg['ID'] . '</td>';
                echo '<td>' . $reg['titulo'] . '</td>';
                echo '<td>' . $reg['clasificacion'] . '</td>';
                echo '<td>' . $reg['genero'] . '</td>';
                echo '<td>' . $reg['idioma'] . '</td>';
                echo '<td>' . $reg['duracion'] . '</td>';
                echo '<td>' . $reg['sinopsis'] . '</td>';
                echo '<td><img height="100px" src="data:Image/jpg;base64,'. base64_encode($reg['imagen']) .'"></td>';
                echo '<td>' . $reg['estado'] . '</td></tr>';
            }
    
            echo '</table>';
        } else {
            echo '<div class="mensaje-error">No hay películas para mostrar.</div>';
        }
    
        $this->cerrarBd();
    }
   
    public function consultarPelicula($id){
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }
    
        $consulta = "SELECT p.ID, p.titulo, c.nombre AS clasificacion, g.nombre AS genero, i.nombre AS idioma, p.duracion, p.sinopsis, p.imagen, e.nombre AS estado
                    FROM pelicula p
                    INNER JOIN clasificacion c ON p.clasificacion_id = c.ID
                    INNER JOIN genero g ON p.genero_id = g.ID
                    INNER JOIN idioma i ON p.idioma_id = i.ID
                    INNER JOIN estado e ON p.estado_id = e.ID
                    WHERE p.ID='$id'";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        echo '<table class="listado">';
        echo '<tr><th>ID</th><th>Título</th><th>Clasificación</th><th>Género</th><th>Idioma</th><th>Duración</th><th>Sinopsis</th><th>Imagen</th><th>Estado</th></tr>';
    
        if ($reg = mysqli_fetch_array($registros)) {
            echo '<tr><td>' . $reg['ID'] . '</td>';
            echo '<td>' . $reg['titulo'] . '</td>';
            echo '<td>' . $reg['clasificacion'] . '</td>';
            echo '<td>' . $reg['genero'] . '</td>';
            echo '<td>' . $reg['idioma'] . '</td>';
            echo '<td>' . $reg['duracion'] . '</td>';
            echo '<td>' . $reg['sinopsis'] . '</td>';
            echo '<td><img height="100px" src="data:Image/jpg;base64,'. base64_encode($reg['imagen']) .'"></td>';
            echo '<td>' . $reg['estado'] . '</td></tr>';
        } else {
            echo '<tr><td colspan="9" class="mensaje-error">No existen registros para esta consulta</td></tr>';
        }
    
        echo '</table>';
    
        $this->cerrarBd();
    }
    
    public function borrarPelicula($id){
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }
    
        $consulta = "SELECT p.ID, p.titulo, c.nombre AS clasificacion, g.nombre AS genero, i.nombre AS idioma, p.duracion, p.sinopsis, p.imagen, e.nombre AS estado
                    FROM pelicula p
                    INNER JOIN clasificacion c ON p.clasificacion_id = c.ID
                    INNER JOIN genero g ON p.genero_id = g.ID
                    INNER JOIN idioma i ON p.idioma_id = i.ID
                    INNER JOIN estado e ON p.estado_id = e.ID
                    WHERE p.ID='$id'";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        echo '<table class="listado">';
        echo '<tr><th>ID</th><th>Título</th><th>Clasificación</th><th>Género</th><th>Idioma</th><th>Duración</th><th>Sinopsis</th><th>Imagen</th><th>Estado</th></tr>';
    
        if ($reg = mysqli_fetch_array($registros)) {
            echo '<tr><td>' . $reg['ID'] . '</td>';
            echo '<td>' . $reg['titulo'] . '</td>';
            echo '<td>' . $reg['clasificacion'] . '</td>';
            echo '<td>' . $reg['genero'] . '</td>';
            echo '<td>' . $reg['idioma'] . '</td>';
            echo '<td>' . $reg['duracion'] . '</td>';
            echo '<td>' . $reg['sinopsis'] . '</td>';
            echo '<td><img height="100px" src="data:Image/jpg;base64,'. base64_encode($reg['imagen']) .'"></td>';
            echo '<td>' . $reg['estado'] . '</td></tr>';
    
            $registros = mysqli_query($this->conectarBd(), "DELETE FROM pelicula WHERE ID='$id'") or die(mysqli_error($this->conectarBd()));
    
            echo '<tr><td colspan="9" class="mensaje-exito">Se efectuó el borrado de la película: ' . $reg['titulo'] . '</td></tr>';
        } else {
            echo '<tr><td colspan="9" class="mensaje-error">No existen registros para eliminar</td></tr>';
        }
    
        echo '</table>';
    
        $this->cerrarBd();
    }
    
    public function modificarPelicula($id){
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }
    
        $consulta = "SELECT p.ID, p.titulo, p.clasificacion_id, p.genero_id, p.idioma_id, p.duracion, p.sinopsis, p.imagen, p.estado_id
                    FROM pelicula p
                    WHERE p.ID='$id'";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        if ($reg = mysqli_fetch_array($registros)) {
            echo "<form action='../controlador/peliculaCtrl.php' method='post' class='form' enctype='multipart/form-data'>
                    <h2 class='titulo'>Modificar película</h2>
                    <div class='form_container'>
                        <div class='form_group'>
                            <label class='form_label'>ID: </label>
                            <input type='number' name='id' class='form_input' value=" . $reg['ID'] . " readonly>
                            <label class='form_label'>Título: </label>
                            <input type='text' name='titulo' class='form_input' value= " . $reg['titulo'] . ">
                            <label class='form_label'>Clasificación: </label>";
                            $this->llenarListaClasificaciones($reg['clasificacion_id']);
                            echo "
                            <label class='form_label'>Género: </label>";
                            $this->llenarListaGeneros($reg['genero_id']);
                            echo "
                            <label class='form_label'>Idioma: </label>";
                            $this->llenarListaIdiomas($reg['idioma_id']);
                            echo "
                            <label class='form_label'>Duración: </label>
                            <input type='number' name='duracion' class='form_input' value= " . $reg['duracion'] . ">
                            <label class='form_label'>Sinopsis: </label>
                            <textarea name='sinopsis' class='form_input' cols='30' rows='10'>" . $reg['sinopsis'] . "</textarea>
                            <label class='form_label'>Imagen actual: </label>";
                            echo '<img class="img-produ" src="data:image/jpg;base64,' . base64_encode($reg['imagen']) .'">';
                            echo "
                            <label class='form_label'>Nueva imagen: </label>
                            <input type='file' name='imagen' class='form_input'>
                            <label class='form_label'>Estado: </label>";
                            $this->llenarListaEstados($reg['estado_id']);
                            echo "
                            <input type='hidden' name='idBuscado' value= " . $reg['ID'] . ">
                        </div>
                        <input type='submit' value='Confirmar' class='form_submit'>
                        <input type='hidden' name='opcion' value='6'>
                    </div>
                </form>";
        }
    
        $this->cerrarBd();
    }
    
    public function actualizarPelicula($id, $titulo, $clasificacion, $genero, $idioma, $duracion, $sinopsis, $imagen, $estado, $idBuscado){
        $consulta = "UPDATE pelicula 
                     SET titulo='$titulo', 
                         clasificacion_id='$clasificacion', 
                         genero_id='$genero', 
                         idioma_id='$idioma', 
                         duracion=$duracion, 
                         sinopsis='$sinopsis', 
                         imagen='$imagen', 
                         estado_id='$estado' 
                     WHERE id=$idBuscado";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die('<div class="mensaje-error">Error al modificar la película: ' . mysqli_error($this->conectarBd()) . '</div>');
    
        if ($registros) {
            echo '<div class="mensaje-exito">Película modificada con éxito</div>';
        } else {
            echo '<div class="mensaje-error">Error al modificar la película</div>';
        }
    
        $this->cerrarBd();
    }
    
    public function llenarListaClasificaciones($clasificacion_seleccionada = null){
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM clasificacion") or die(mysqli_error($this->conectarBd()));
    
        echo '<select name="clasificacion" class="form_input" required>';
        echo '<option selected disabled>Seleccione una clasificación...</option>';
    
        while ($reg = mysqli_fetch_array($registros)) {
            $selected = ($clasificacion_seleccionada == $reg['ID']) ? 'selected' : '';
            echo "<option value='$reg[0]' $selected> $reg[1]</option>";
        }
    
        echo '</select> <br>';
    
        $this->cerrarBd();
    }
    
    public function llenarListaIdiomas($idioma_seleccionado = null){
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM idioma") or die(mysqli_error($this->conectarBd()));
    
        echo '<select name="idioma" class="form_input" required>';
        echo '<option selected disabled>Seleccione un idioma...</option>';
    
        while ($reg = mysqli_fetch_array($registros)) {
            $selected = ($idioma_seleccionado == $reg['ID']) ? 'selected' : '';
            echo "<option value='$reg[0]' $selected> $reg[1]</option>";
        }
    
        echo '</select> <br>';
    
        $this->cerrarBd();
    }
    
    public function llenarListaEstados($estado_seleccionado = null){
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM estado") or die(mysqli_error($this->conectarBd()));
    
        echo '<select name="estado" class="form_input" required>';
        echo '<option selected disabled>Seleccione un estado...</option>';
    
        while ($reg = mysqli_fetch_array($registros)) {
            $selected = ($estado_seleccionado == $reg['ID']) ? 'selected' : '';
            echo "<option value='$reg[0]' $selected> $reg[1]</option>";
        }
    
        echo '</select> <br>';
    
        $this->cerrarBd();
    }
    
    public function llenarListaGeneros($genero_seleccionado = null){
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM genero") or die(mysqli_error($this->conectarBd()));
    
        echo '<select name="genero" class="form_input" required>';
        echo '<option selected disabled>Seleccione un género...</option>';
    
        while ($reg = mysqli_fetch_array($registros)) {
            $selected = ($genero_seleccionado == $reg['ID']) ? 'selected' : '';
            echo "<option value='$reg[0]' $selected> $reg[1]</option>";
        }
    
        echo '</select> <br>';
    
        $this->cerrarBd();
    }    

    public function mostrarPeliculas($id) {
        $conexion = $this->conectarBd();
        $registros = mysqli_query($conexion, "SELECT p.*, c.nombre AS clasificacion_nombre FROM pelicula p
                                          INNER JOIN clasificacion c ON p.clasificacion_id = c.ID
                                          WHERE p.estado_id=$id") or die(mysqli_error($conexion));
    
        while ($reg = mysqli_fetch_array($registros)) {
            $idPelicula = $reg['ID'];
            $token = hash_hmac('sha1', $idPelicula, KEY_TOKEN);
            $imagenCodificada = base64_encode($reg['imagen']);
    
            echo "
            <div class='tarjeta-pelicula'>
                <a href='descripcionPelicula.php?id=$idPelicula&token=$token'>
                    <img class='img-pelicula' src='data:image/jpg;base64,$imagenCodificada'>
                    <div class='nombre-pelicula'>$reg[titulo]</div>
                    <div class='clasificacion-pelicula'>$reg[clasificacion_nombre]</div>
                </a>
            </div>";
        }
    }
    
    public function mostrarDescripcionPelicula($id, $token) {
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }
    
        $token_tmp = hash_hmac('sha1', $id, KEY_TOKEN);
        if ($token != $token_tmp) {
            echo '<div class="mensaje-error">Error de seguridad: Token no válido.</div>';
            return;
        }
    
        $consulta = "SELECT p.ID, p.titulo, c.nombre AS clasificacion, g.nombre AS genero, i.nombre AS idioma, p.duracion, p.sinopsis, p.imagen
                    FROM pelicula p
                    INNER JOIN clasificacion c ON p.clasificacion_id = c.ID
                    INNER JOIN genero g ON p.genero_id = g.ID
                    INNER JOIN idioma i ON p.idioma_id = i.ID
                    WHERE p.ID='$id'";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        if ($reg = mysqli_fetch_array($registros)) {
            echo '<div class="pelicula-detalle">';
            echo '<img src="data:image/jpg;base64,' . base64_encode($reg['imagen']) . '" class="img-pelicula">';
            echo '<div class="info">';
            echo '<h2>' . $reg['titulo'] . '</h2>';
            echo '<p><strong>Clasificación:</strong> ' . $reg['clasificacion'] . '</p>';
            echo '<p><strong>Género:</strong> ' . $reg['genero'] . '</p>';
            echo '<p><strong>Idioma:</strong> ' . $reg['idioma'] . '</p>';
            echo '<p><strong>Duración:</strong> ' . $reg['duracion'] . ' minutos</p>';
            echo '<p class="sinopsis"><strong>Sinopsis:</strong> ' . $reg['sinopsis'] . '</p>';
            echo '</div>';
            echo '</div>';
        } else {
            echo '<div class="mensaje-error">No existen registros para esta película.</div>';
        }
    
        $this->cerrarBd();
    }
      
}

?>
