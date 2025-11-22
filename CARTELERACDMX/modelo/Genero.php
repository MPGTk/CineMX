<?php


class Genero {

    private $nombre;

    public function inicializar($nombre) {
        $this->nombre = $nombre;
    }

    public function conectarBd() {
        $con = mysqli_connect("localhost", "u711130209_alexis", "Carros0192", "u711130209_cartelera");

        if (!$con) {
            die("Problemas con la conexión a la base de datos: " . mysqli_connect_error());
        }

        return $con;
    }

    public function cerrarBd() {
        mysqli_close($this->conectarBd());
    }

    public function ingresarGenero() {
        $nombre = $this->nombre;
    
        // Convertir la primera letra del nombre del género a mayúscula y el resto a minúsculas
        $nombreFormateado = ucfirst(strtolower($nombre));
    
        // Consultar si el género ya existe en la base de datos (ignorando mayúsculas y minúsculas)
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM genero WHERE LOWER(nombre) = LOWER('$nombre')") or die(mysqli_error($this->conectarBd()));
    
        if ($reg = mysqli_fetch_array($registros)) {
            echo '<div class="mensaje-error">Género ya registrado en la base de datos</div>';
        } else {
            // Insertar el nuevo género
            mysqli_query($this->conectarBd(), "INSERT INTO genero(nombre) VALUES ('$nombreFormateado')") or die('<div class="mensaje-error">Problemas en el insert' . mysqli_error($this->conectarBd()) . '</div>');
    
            echo '<div class="mensaje-exito">Nuevo género almacenado en la base de datos</div>';
        }
    }
    

    public function enlistarGeneros() {
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM genero") or die(mysqli_error($this->conectarBd()));

        if (mysqli_num_rows($registros) > 0) {
            echo '<table class="listado">';
            echo '<tr><th>ID</th><th>Nombre</th></tr>';

            while ($reg = mysqli_fetch_array($registros)) {
                echo '<tr><td>' . $reg[0] . '</td>';
                echo '<td>' . $reg[1] . '</td></tr>';
            }

            echo '</table>';
        } else {
            echo '<div class="mensaje-error">No hay géneros para mostrar.</div>';
        }

        $this->cerrarBd();
    }

    public function consultarGenero($id) {
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }

        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM genero WHERE ID='$id'") or die(mysqli_error($this->conectarBd()));

        if ($reg = mysqli_fetch_array($registros)) {
            echo '<div class="producto-detalle">';
            echo '<p>ID: ' . $reg[0] . '</p>';
            echo '<p>Nombre: ' . $reg[1] . '</p>';
            echo '</div>';
        } else {
            echo '<div class="mensaje-error">No existen registros para esta consulta</div>';
        }

        $this->cerrarBd();
    }

    public function borrarGenero($id) {
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }

        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM genero WHERE ID='$id'") or die(mysqli_error($this->conectarBd()));

        if ($reg = mysqli_fetch_array($registros)) {
            echo '<div class="producto-detalle">';
            echo '<p>ID: ' . $reg[0] . '</p>';
            echo '<p>Nombre: ' . $reg[1] . '</p>';

            $registros = mysqli_query($this->conectarBd(), "DELETE FROM genero WHERE ID='$id'") or die(mysqli_error($this->conectarBd()));

            echo "<p>Se efectuó el borrado del género: " . $reg[1] . '</p>';
            echo '</div>';
        } else {
            echo '<div class="mensaje-error">No existen registros para eliminar</div>';
        }

        $this->cerrarBd();
    }

    public function modificarGenero($id) {
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }

        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM genero WHERE ID='$id'") or die(mysqli_error($this->conectarBd()));

        if ($reg = mysqli_fetch_array($registros)) {
            echo "<form action='../controlador/generoCtrl.php' method='post' class='form'>
                    <h2 class='titulo'>Modificar género</h2>
                    <div class='form_container'>
                        <div class='form_group'>
                            <label class='form_label'>ID: </label>
                            <input type='number' name='id' class='form_input' value=" . $reg[0] . " readonly>
                            <label class='form_label'>Nombre: </label>
                            <input type='text' name='nombre'  class='form_input' value= " . $reg[1] . ">
                        </div>
                        <input type='submit' value='Confirmar' class='form_submit'>
                        <input type='hidden' name='idBuscado' value= " . $reg[0] . ">
                        <input type='hidden' name='opcion' value='6'>
                    </div>
                </form>";
        }

        $this->cerrarBd();
    }

    public function actualizarGenero($id, $nombre, $idBuscado) {
        $consulta = "UPDATE genero SET ID=$id, nombre='$nombre' WHERE ID=$idBuscado";

        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));

        if ($registros) {
            echo '<div class="mensaje-exito">Género modificado con éxito</div>';
        } else {
            echo '<div class="mensaje-error">Error al modificar el género: ' . mysqli_error($this->conectarBd()) . '</div>';
        }

        $this->cerrarBd();
    }
}

?>
