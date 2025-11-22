<?php


class PeliculaGenero {
    
    private function conectarBd() {
        $con = mysqli_connect("localhost", "u711130209_alexis", "Carros0192", "u711130209_cartelera");

        if (!$con) {
            die("Problemas con la conexión a la base de datos: " . mysqli_connect_error());
        }

        return $con;
    }

    private function cerrarBd() {
        mysqli_close($this->conectarBd());
    }

    public function asociarPeliculaGenero($peliculaID, $generoID) {
        $consulta = "INSERT INTO PeliculaGenero (pelicula_id, genero_id) VALUES ($peliculaID, $generoID)";

        mysqli_query($this->conectarBd(), $consulta) or die("Problemas en la inserción: " . mysqli_error($this->conectarBd()));

        echo "Asociación entre película y género creada con éxito.";
        
        $this->cerrarBd();
    }

    public function listarPeliculasPorGenero($generoID) {
        $consulta = "SELECT pelicula_id FROM PeliculaGenero WHERE genero_id = $generoID";

        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));

        if (mysqli_num_rows($registros) > 0) {
            echo '<ul>';
            while ($reg = mysqli_fetch_array($registros)) {
                echo '<li>Película ID: ' . $reg[0] . '</li>';
            }
            echo '</ul>';
        } else {
            echo "No hay películas asociadas a este género.";
        }

        $this->cerrarBd();
    }

    public function listarGenerosPorPelicula($peliculaID) {
        $consulta = "SELECT genero_id FROM PeliculaGenero WHERE pelicula_id = $peliculaID";

        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));

        if (mysqli_num_rows($registros) > 0) {
            echo '<ul>';
            while ($reg = mysqli_fetch_array($registros)) {
                echo '<li>Género ID: ' . $reg[0] . '</li>';
            }
            echo '</ul>';
        } else {
            echo "No hay géneros asociados a esta película.";
        }

        $this->cerrarBd();
    }

    public function eliminarAsociacionPeliculaGenero($peliculaID, $generoID) {
        $consulta = "DELETE FROM PeliculaGenero WHERE pelicula_id = $peliculaID AND genero_id = $generoID";

        mysqli_query($this->conectarBd(), $consulta) or die("Problemas en la eliminación: " . mysqli_error($this->conectarBd()));

        echo "Asociación entre película y género eliminada con éxito.";
        
        $this->cerrarBd();
    }
}
?>
