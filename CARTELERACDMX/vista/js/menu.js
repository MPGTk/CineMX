const hamburger = document.querySelector(".fa-bars");
const menu = document.querySelector(".menu");

hamburger.addEventListener("click", ()=>{
    menu.classList.toggle("desplegar")
})

window.addEventListener("click", e=>{
    if(menu.classList.contains("desplegar") && e.target != menu && e.target != hamburger){
            menu.classList.toggle("desplegar")
    }
})
