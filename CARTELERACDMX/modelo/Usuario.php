<?php

class Usuario{
    private $username;
    private $password;
    private $rol_id;
    private $dominio_id;

    public function inicializar($username, $password, $rol_id, $dominio_id){
        $this->username = $username;
        $this->password = $password;
        $this->rol_id = $rol_id;
        $this->dominio_id = $dominio_id;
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

    public function ingresarUsuario() {
        $consulta = "SELECT nombre FROM dominio WHERE ID = '$this->dominio_id'";
        $resultado = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        if ($regDominio = mysqli_fetch_assoc($resultado)) {
            $usuarioCompleto = $this->username . $regDominio['nombre'];
    
            $consultaUsuarioExistente = "SELECT ID FROM usuario WHERE username = '$usuarioCompleto'";
            $resultadoUsuarioExistente = mysqli_query($this->conectarBd(), $consultaUsuarioExistente) or die(mysqli_error($this->conectarBd()));
    
            if (mysqli_num_rows($resultadoUsuarioExistente) > 0) {
                echo '<div class="mensaje-error">El usuario ya está registrado en la base de datos</div>';
            } else {
                $consultaInsercion = "INSERT INTO usuario(username, password, rol_id, dominio_id) VALUES ('$usuarioCompleto', '$this->password', '$this->rol_id', '$this->dominio_id')";
                mysqli_query($this->conectarBd(), $consultaInsercion) or die('<div class="mensaje-error">Problemas en el insert' . mysqli_error($this->conectarBd()) . '</div>');
    
                echo '<div class="mensaje-exito">Nuevo usuario almacenado en la base de datos</div>';
            }
        } else {
            echo '<div class="mensaje-error">No se encontró el dominio para el usuario</div>';
        }
    }
    
    public function enlistarUsuarios(){
        $consulta = "SELECT u.ID, u.username, r.nombre AS rol_nombre
                     FROM usuario u
                     INNER JOIN rol r ON u.rol_id = r.ID
                     INNER JOIN dominio d ON u.dominio_id = d.ID";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        if (mysqli_num_rows($registros) > 0) {
            echo '<table class="listado">';
            echo '<tr><th>ID</th><th>Username</th><th>Rol</th></tr>';
    
            while ($reg = mysqli_fetch_array($registros)) {
                echo '<tr><td>' . $reg['ID'] . '</td>';
                echo '<td>' . $reg['username'] . '</td>';
                echo '<td>' . $reg['rol_nombre'] . '</td></tr>';
            }
    
            echo '</table>';
        } else {
            echo '<div class="mensaje-error">No hay usuarios para mostrar.</div>';
        }
    
        $this->cerrarBd();
    }
    
    public function consultarUsuario($id){
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }
    
        $consulta = "SELECT u.ID, u.username, r.nombre AS rol_nombre
                     FROM usuario u
                     INNER JOIN rol r ON u.rol_id = r.ID
                     INNER JOIN dominio d ON u.dominio_id = d.ID
                     WHERE u.ID='$id'";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        echo '<table class="listado">';
        echo '<tr><th>ID</th><th>Username</th><th>Rol</th></tr>';
    
        if ($reg = mysqli_fetch_array($registros)) {
            echo '<tr><td>' . $reg['ID'] . '</td>';
            echo '<td>' . $reg['username'] . '</td>';
            echo '<td>' . $reg['rol_nombre'] . '</td></tr>';
        } else {
            echo '<tr><td colspan="3" class="mensaje-error">No existen registros para esta consulta</td></tr>';
        }
    
        echo '</table>';
    
        $this->cerrarBd();
    }
    
    public function borrarUsuario($id){
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }
    
        $consulta = "SELECT u.ID, u.username, r.nombre AS rol_nombre
                     FROM usuario u
                     INNER JOIN rol r ON u.rol_id = r.ID
                     INNER JOIN dominio d ON u.dominio_id = d.ID
                     WHERE u.ID='$id'";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        echo '<table class="listado">';
        echo '<tr><th>ID</th><th>Username</th><th>Rol</th></tr>';
    
        if ($reg = mysqli_fetch_array($registros)) {
            echo '<tr><td>' . $reg['ID'] . '</td>';
            echo '<td>' . $reg['username'] . '</td>';
            echo '<td>' . $reg['rol_nombre'] . '</td></tr>';
    
            $borrarRegistro = mysqli_query($this->conectarBd(), "DELETE FROM usuario WHERE ID='$id'") or die(mysqli_error($this->conectarBd()));
    
            echo '<tr><td colspan="3" class="mensaje-exito">Se efectuó el borrado del usuario ' . $reg['username'] . '</td></tr>';
        } else {
            echo '<tr><td colspan="3" class="mensaje-error">No existen registros para eliminar</td></tr>';
        }
    
        echo '</table>';
    
        $this->cerrarBd();
    }
    
    public function modificarUsuario($id){
        if (!is_numeric($id)) {
            echo '<div class="mensaje-error">Error: El ID debe ser un número entero válido.</div>';
            return;
        }
    
        $consulta = "SELECT u.ID, u.username, u.password, u.rol_id, u.dominio_id
                     FROM usuario u
                     WHERE u.ID='$id'";
    
        $registros = mysqli_query($this->conectarBd(), $consulta) or die(mysqli_error($this->conectarBd()));
    
        if ($usuario = mysqli_fetch_array($registros)) {
    
            $idUsuario = $usuario['ID'];
            $username = $usuario['username'];
            $password = $usuario['password'];
            $rolID = $usuario['rol_id'];
            $dominioID = $usuario['dominio_id'];
    
            echo "<form action='../controlador/usuarioCtrl.php' method='post' class='form'>
                    <h2 class='titulo'>Modificar usuario</h2>
                    <div class='form_container'>
                        <div class='form_group'>
                            <label class='form_label'>ID: </label>
                            <input type='number' name='id' class='form_input' value=" . $idUsuario . " readonly>
                            
                            <div style='display: flex; margin-bottom: 15px;'>
                                <input type='text' name='username' class='form_input' style='flex: 1;' placeholder='Nombre de usuario' value='" . $this->quitarDominioUsername($username) . "'>
    
                                <!-- Campo de selección para el dominio -->
                                ";
                                $this->llenarListaDominios($dominioID); 
                                echo "
                            </div>
                            
                            <label class='form_label'>Password: </label>
                            <input type='password' name='password' class='form_input' value= " . $password . ">
                            
                            <label class='form_label'>Role: </label>
                            ";
                            $this->llenarListaRoles($rolID); 
                            echo "
                            
                            <input type='hidden' name='idBuscado' value= " . $idUsuario . ">
                        </div>
                        <input type='submit' value='Confirmar' class='form_submit'>
                        <input type='hidden' name='opcion' value='6'>
                    </div>
                </form>";
        }
    
        $this->cerrarBd();
    }
    
    public function quitarDominioUsername($username) {
        
        $posicionArroba = strrpos($username, '@');
    
        if ($posicionArroba !== false) {
            return substr($username, 0, $posicionArroba);
        }
    
        return $username;
    }

    public function actualizarUsuario($id, $username, $password, $rol_id, $dominio_id, $idBuscado) {
        $consultaDominio = "SELECT nombre FROM dominio WHERE ID = '$dominio_id'";
        $resultadoDominio = mysqli_query($this->conectarBd(), $consultaDominio) or die(mysqli_error($this->conectarBd()));
    
        if ($regDominio = mysqli_fetch_assoc($resultadoDominio)) {
            
            $usuarioCompleto = $username . $regDominio['nombre'];
    
            $consultaUsuarioExistente = "SELECT ID FROM usuario WHERE username = '$usuarioCompleto' AND ID != '$idBuscado'";
            $resultadoUsuarioExistente = mysqli_query($this->conectarBd(), $consultaUsuarioExistente) or die(mysqli_error($this->conectarBd()));
    
            if (mysqli_num_rows($resultadoUsuarioExistente) > 0) {
                echo '<div class="mensaje-error">El nombre de usuario ya está registrado en la base de datos</div>';
            } else {
                
                $consulta = "UPDATE usuario SET id=$id, username='$usuarioCompleto', password='$password', rol_id='$rol_id', dominio_id='$dominio_id' WHERE ID=$idBuscado";
                $registros = mysqli_query($this->conectarBd(), $consulta) or die('<div class="mensaje-error">Error al modificar el usuario: ' . mysqli_error($this->conectarBd()) . '</div>');
    
                echo '<div class="mensaje-exito">Usuario modificado con éxito</div>';
            }
        } else {
            echo '<div class="mensaje-error">No se encontró el dominio para el usuario</div>';
        }
    
        $this->cerrarBd();
    }
    
    public function validarInicioSesion(){
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM usuario WHERE username = '$this->username' AND password = '$this->password'") or
            die(mysqli_error($this->conectarBd()));
    
        if ($reg = mysqli_fetch_array($registros)) {
            // Usuario válido
            header('Location: ' . ($reg['rol_id'] == 1 ? '../vista/ADMIN/indexADMIN.php' : '../vista/ADMIN/indexEmpleado.php'));
            exit();
        } else {
            header('Location: ../../CARTELERACDMX/vista/ADMIN/inises_admin.php?error=1');
            exit();
        }
    
        $this->cerrarBd();
    }
    
    public function llenarListaRoles($rol_seleccionado = null){
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM rol") or die(mysqli_error($this->conectarBd()));
    
        echo '<select name="role" class="form_input" required>';
        echo '<option selected disabled>Seleccione un rol...</option>';
    
        while ($reg = mysqli_fetch_array($registros)) {
            $selected = ($rol_seleccionado == $reg['ID']) ? 'selected' : '';
            echo "<option value='$reg[0]' $selected> $reg[1]</option>";
        }
    
        echo '</select> <br>';
    
        $this->cerrarBd();
    }
    
    public function llenarListaDominios($dominio_seleccionado = null){
        $registros = mysqli_query($this->conectarBd(), "SELECT * FROM dominio") or die(mysqli_error($this->conectarBd()));
    
        echo '<select name="dominio" class="form_input" style="width: 200px;">';
        echo '<option selected disabled>Seleccione un dominio...</option>';
    
        while ($reg = mysqli_fetch_array($registros)) {
            $selected = ($dominio_seleccionado == $reg['ID']) ? 'selected' : '';
            echo "<option value='$reg[0]' $selected> $reg[1]</option>";
        }
    
        echo '</select> <br>';
    
        $this->cerrarBd();
    }
    
}

?>
