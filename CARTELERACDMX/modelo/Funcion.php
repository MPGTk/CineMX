<?php


class Funcion {

    private $id;
    private $pelicula_id;
    private $sala_id;
    private $sucursal_id;
    private $user_id;
    private $fecha_hora_inicio;

    public function inicializar($id, $pelicula_id, $sala_id, $sucursal_id, $user_id, $fecha_hora_inicio) {
        $this->id = $id;
        $this->pelicula_id = $pelicula_id;
        $this->sala_id = $sala_id;
        $this->sucursal_id = $sucursal_id;
        $this->user_id = $user_id;
        $this->fecha_hora_inicio = $fecha_hora_inicio;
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


    public function enlistarFunciones() {
        $query = "SELECT funcion.ID, pelicula.titulo, sala.numero, sucursal.nombre AS sucursal_nombre, usuario.username, funcion.fecha_hora_inicio
                  FROM funcion
                  INNER JOIN pelicula ON funcion.pelicula_id = pelicula.ID
                  INNER JOIN sala ON funcion.sala_id = sala.ID
                  INNER JOIN sucursal ON funcion.sucursal_id = sucursal.ID
                  INNER JOIN usuario ON funcion.user_id = usuario.ID";
        
        $registros = mysqli_query($this->conectarBd(), $query) or die(mysqli_error($this->conectarBd()));

        if (mysqli_num_rows($registros) > 0) {
            echo '<table class="listado">';
            echo '<tr><th>ID</th><th>Película</th><th>Sala</th><th>Sucursal</th><th>Usuario</th><th>Fecha y Hora de Inicio</th></tr>';

            while ($reg = mysqli_fetch_array($registros)) {
                echo '<tr><td>' . $reg[0] . '</td>';
                echo '<td>' . $reg[1] . '</td>';
                echo '<td>' . $reg[2] . '</td>';
                echo '<td>' . $reg[3] . '</td>';
                echo '<td>' . $reg[4] . '</td>';
                echo '<td>' . $reg[5] . '</td></tr>';
            }

            echo '</table>';
        } else {
            echo "No hay funciones para mostrar.";
        }

        $this->cerrarBd();
    }


}

?>
