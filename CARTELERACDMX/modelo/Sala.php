<?php


class Sala {

    private $numero;
    private $capacidad;

    public function inicializar($numero, $capacidad) {
        $this->numero = $numero;
        $this->capacidad = $capacidad;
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

    public function ingresarSala() {
        $registros = mysqli_query($this->conectarBd(), "select * from sala where numero = $this->numero") or die(mysqli_error($this->conectarBd()));

        if ($reg = mysqli_fetch_array($registros)) {
            echo '<div class="mensaje-error">Sala ya registrada en la base de datos</div>';
        } else {
            mysqli_query($this->conectarBd(), "INSERT INTO sala(numero, capacidad) values ($this->numero, $this->capacidad)") or die('<div class="mensaje-error">Problemas en el insert' . mysqli_error($this->conectarBd()) . '</div>');

            echo '<div class="mensaje-exito">Nueva sala almacenada en la base de datos</div>';
        }
    }

    public function enlistarSalas() {
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM sala") or die(mysqli_error($this->conectarBd()));

        if (mysqli_num_rows($registros) > 0) {
            echo '<table class="listado">';
            echo '<tr><th>ID</th><th>Número</th><th>Capacidad</th></tr>';

            while ($reg = mysqli_fetch_array($registros)) {
                echo '<tr><td>' . $reg[0] . '</td>';
                echo '<td>' . $reg[1] . '</td>';
                echo '<td>' . $reg[2] . '</td></tr>';
            }

            echo '</table>';
        } else {
            echo '<div class="mensaje-error">No hay salas para mostrar.</div>';
        }

        $this->cerrarBd();
    }

    public function consultarSala($id) {
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }

        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM sala WHERE ID=$id") or die(mysqli_error($this->conectarBd()));

        if ($reg = mysqli_fetch_array($registros)) {
            echo '<div class="producto-detalle">';
            echo '<p>ID: ' . $reg[0] . '</p>';
            echo '<p>Número: ' . $reg[1] . '</p>';
            echo '<p>Capacidad: ' . $reg[2] . '</p>';
            echo '</div>';
        } else {
            echo '<div class="mensaje-error">No existen registros para esta consulta</div>';
        }

        $this->cerrarBd();
    }

    public function borrarSala($id) {
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }

        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM sala WHERE ID=$id") or die(mysqli_error($this->conectarBd()));

        if ($reg = mysqli_fetch_array($registros)) {
            echo '<div class="producto-detalle">';
            echo '<p>ID: ' . $reg[0] . '</p>';
            echo '<p>Número: ' . $reg[1] . '</p>';
            echo '<p>Capacidad: ' . $reg[2] . '</p>';

            $registros = mysqli_query($this->conectarBd(), "DELETE FROM sala WHERE ID=$id") or die(mysqli_error($this->conectarBd()));

            echo "<p>Se efectuó el borrado de la sala con número: " . $reg[1] . '</p>';
            echo '</div>';
        } else {
            echo '<div class="mensaje-error">No existen registros para eliminar</div>';
        }

        $this->cerrarBd();
    }

    public function modificarSala($id) {
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }

        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM sala WHERE ID=$id") or die(mysqli_error($this->conectarBd()));

        if ($reg = mysqli_fetch_array($registros)) {
            echo "<form action='../controlador/salaCtrl.php' method='post' class='form'>
                    <h2 class='titulo'>Modificar sala</h2>
                    <div class='form_container'>
                        <div class='form_group'>
                            <label class='form_label'>ID: </label>
                            <input type='number' name='id' class='form_input' value=" . $reg[0] . " readonly>
                            <label class='form_label'>Número: </label>
                            <input type='number' name='numero' class='form_input' value=" . $reg[1] . ">
                            <label class='form_label'>Capacidad: </label>
                            <input type='number' name='capacidad' class='form_input' value=" . $reg[2] . ">
                        </div>
                        <input type='submit' value='Confirmar' class='form_submit'>
                        <input type='hidden' name='opcion' value='6'>
                    </div>
                </form>";
        }

        $this->cerrarBd();
    }

    public function actualizarSala($id, $numero, $capacidad) {
        $consulta = "UPDATE sala SET ID=$id, numero=$numero, capacidad=$capacidad WHERE ID=$id";

        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));

        if ($registros) {
            echo '<div class="mensaje-exito">Sala modificada con éxito</div>';
        } else {
            echo '<div class="mensaje-error">Error al modificar la sala: ' . mysqli_error($this->conectarBd()) . '</div>';
        }

        $this->cerrarBd();
    }
}

?>
