document.getElementById("btn_registro").addEventListener("click", registrar);
document.getElementById("btn_login").addEventListener("click", iniciarSesion);
window.addEventListener("resize", anchoPagina);

var caja_delantera = document.querySelector(".caja_delantera");
var form_login = document.querySelector(".form_login");
var form_registro = document.querySelector(".form_registro");
var caja_trasera_login = document.querySelector(".caja_trasera_login");
var caja_trasera_registro = document.querySelector(".caja_trasera_registro");

function anchoPagina() {
    if (window.innerWidth > 800) {
        caja_trasera_login.style.display = "block";
        caja_trasera_registro.style.display = "block";
    } else {
        caja_trasera_registro.style.display = "block";
        caja_trasera_registro.style.opacity = "1";
        caja_trasera_login.style.display = "none";
        form_login.style.display = "block";
        form_registro.style.display = "none";
        caja_delantera.style.left = "0px";
    }
}

anchoPagina();

function registrar() {
    var isWideScreen = window.innerWidth > 800;

    form_registro.style.display = "block";
    caja_delantera.style.left = isWideScreen ? "410px" : "0px";
    form_login.style.display = "none";

    if (!isWideScreen) {
        caja_trasera_registro.style.display = "none";
        caja_trasera_login.style.display = "block";
        caja_trasera_login.style.opacity = "1";
    } else {
        caja_trasera_registro.style.opacity = "0";
        caja_trasera_login.style.opacity = "1";
    }
}

function iniciarSesion() {
    var isWideScreen = window.innerWidth > 800;

    form_registro.style.display = "none";
    caja_delantera.style.left = isWideScreen ? "10px" : "0px";
    form_login.style.display = "block";

    if (isWideScreen) {
        caja_trasera_registro.style.opacity = "1";
        caja_trasera_login.style.opacity = "0";
    } else {
        caja_trasera_registro.style.display = "block";
        caja_trasera_login.style.display = "none";
    }
}
