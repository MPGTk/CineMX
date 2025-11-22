<main class="contenido_form">

    <div class="formularios">

        <div class="caja_trasera">

            <div class="caja_trasera_login">

                <h3>¿Ya tienes una cuenta?</h3>
                <p>Inicia sesión para entrar en la página</p>
                <button id="btn_login">Iniciar sesión</button>

            </div>

            <div class="caja_trasera_registro">

                <h3>¿Aún no tienes una cuenta?</h3>
                <p>Registrate para que puedas iniciar sesión</p>
                <button id="btn_registro">Registrarse</button>

            </div>

        </div>

        <div class="caja_delantera">

            <form action="" class="form_login">

                <h2>Iniciar sesión</h2>

                <label for="email_login"></label>
                <input type="email" id="email_login" name="email_login" placeholder="Correo Electrónico" required>

                <label for="password_login"></label>
                <input type="password" id="password_login" name="password_login" placeholder="Contraseña" required>

                <button type="submit">Entrar</button>

            </form>

            <form action="" class="form_registro">

                <h2>Crear una cuenta</h2>

                <label for="nombre"></label>
                <input type="text" id="nombre" name="nombre" placeholder="Nombre(s)" required>

                <label for="apellido_paterno"></label>
                <input type="text" id="apellido_paterno" name="apellido_paterno" placeholder="Apellido paterno" required>

                <label for="apellido_materno"></label>
                <input type="text" id="apellido_materno" name="apellido_materno" placeholder="Apellido materno" required>

                <label for="email_registro"></label>
                <input type="email" id="email_registro" name="email_registro" placeholder="Correo electrónico" required>

                <label for="telefono"></label>
                <input type="tel" id="telefono" name="telefono" placeholder="Número de teléfono" required>

                <label for="password_registro"></label>
                <input type="password" id="password_registro" name="password_registro" placeholder="Contraseña" required>

                <label for="confirm_password"></label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirmar contraseña" required>

                <button type="submit">Registrarse</button>

            </form>
        </div>
    </div>
</main>
