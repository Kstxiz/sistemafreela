function toggleMenu(){

let menu = document.getElementById("perfilMenu");

if(menu.style.display === "block"){
menu.style.display = "none";
}else{
menu.style.display = "block";
}

}

window.onclick = function(event){

if(!event.target.matches('.dropbtn')){

let menu = document.getElementById("perfilMenu");

if(menu && menu.style.display === "block"){
menu.style.display = "none";
}

}

}

function limparBusca(){

let campo = document.getElementById("busca");
let botaoLimpar = document.querySelector(".clear-btn");

if(!campo) return;

campo.value = "";
if(botaoLimpar) botaoLimpar.style.display = "none";
campo.focus();

}

document.addEventListener("DOMContentLoaded", function(){

const campoBusca = document.getElementById("busca");
const botaoLimpar = document.querySelector(".clear-btn");

if(campoBusca && botaoLimpar){
campoBusca.addEventListener("input", function(){
botaoLimpar.style.display = campoBusca.value ? "block" : "none";
});

botaoLimpar.addEventListener("click", limparBusca);
}

const contadores = document.querySelectorAll(".contador");

if(!contadores.length) return;

let recarregando = false;

contadores.forEach(function(el){

const valorTempo = el.dataset.tempo;
const tempoFinal = new Date(valorTempo.replace(" ", "T")).getTime();
let intervalo = null;

if(Number.isNaN(tempoFinal)){
el.textContent = "";
return;
}

function atualizar(){

const agora = new Date().getTime();
const diff = tempoFinal - agora;

if(diff <= 0){

el.textContent = "Expirado";

if(intervalo){
clearInterval(intervalo);
}

if(!recarregando){
recarregando = true;
setTimeout(function(){
location.reload();
}, 1000);
}

return;
}

const horas = Math.floor(diff / (1000 * 60 * 60));
const minutos = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
const segundos = Math.floor((diff % (1000 * 60)) / 1000);

el.textContent = horas + "h " + minutos + "m " + segundos + "s";

}

atualizar();
intervalo = setInterval(atualizar, 1000);

});

});
