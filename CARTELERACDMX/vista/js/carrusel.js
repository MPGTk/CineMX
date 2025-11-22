//  const carrusel=document.querySelector("#carrusel");
//  let carruselSeccion=document.querySelectorAll(".carrusel-seccion");
//  let carruselSeccionUlti=carruselSeccion[carruselSeccion.length-1];

//  const btnDer=document.querySelector("#btn-der");
//  const btnIzq=document.querySelector("#btn-izq");

//  carrusel.insertAdjacentElement("afterbegin", carruselSeccionUlti);

//  function moverDerecha() {
//     let carruselSeccionPrimero=document.querySelectorAll(".carrusel-seccion")[0];
//     carrusel.style.margenIzq="-200%";
//     carrusel.style.transicion="all 0.5s";
//     setTimeout(function(){
//         carrusel.style.transicion="none";
//         carrusel.insertAdjacentElement("beforeend", carruselSeccionPrimero);
//         carrusel.style.margenIzq="-100%";
//     }, 500);
//  }

//  function moverIzquierda() {
//     let carruselSeccion=document.querySelectorAll(".carrusel-seccion");
//     let carruselSeccionUlti=carruselSeccion[carruselSeccion.length-1];
//     carrusel.style.margenIzq="0";
//     carrusel.style.transicion="all 0.5s";
//     setTimeout(function(){
//         carrusel.style.transicion="none";
//         carrusel.insertAdjacentElement("afterbegin", carruselSeccionUlti);
//         carrusel.style.margenIzq="-100%";
//     }, 500);
//  }

//  btnDer.addEventListener("click", function(){
//     moverDerecha();
//  });



// btnIzq.addEventListener("click", function(){
//    moverIzquierda();
// });

// setInterval(function(){
//     moverDerecha()
// }, 6500);

const carrusel = document.querySelector("#carrusel");
let carruselSeccion = document.querySelectorAll(".carrusel-seccion");
let carruselSeccionUlti = carruselSeccion[carruselSeccion.length - 1];

const btnDer = document.querySelector("#btn-der");
const btnIzq = document.querySelector("#btn-izq");

carrusel.insertAdjacentElement("afterbegin", carruselSeccionUlti);

function moverDerecha() {
    let carruselSeccionPrimero = document.querySelectorAll(".carrusel-seccion")[0];
    carrusel.style.marginLeft = "-200%";
    carrusel.style.transition = "all 0.5s";
    setTimeout(function () {
        carrusel.style.transition = "none";
        carrusel.insertAdjacentElement("beforeend", carruselSeccionPrimero);
        carrusel.style.marginLeft = "-100%";
    }, 500);
}

function moverIzquierda() {
    carrusel.style.marginLeft = "0";
    carrusel.style.transition = "all 0.5s";
    setTimeout(function () {
        carrusel.style.transition = "none";
        carrusel.insertAdjacentElement("afterbegin", carruselSeccionUlti);
        carrusel.style.marginLeft = "-100%";
    }, 500);
}

btnDer.addEventListener("click", function () {
    moverDerecha();
});

btnIzq.addEventListener("click", function () {
    moverIzquierda();
});

setInterval(function () {
    moverDerecha();
}, 6500);
