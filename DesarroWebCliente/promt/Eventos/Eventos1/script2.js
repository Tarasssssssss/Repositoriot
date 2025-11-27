const div = document.getElementById("div1");
div.addEventListener("click", (evento) =>  {
    manejado(evento);
});
div.addEventListener("mouseover", (evento) =>  {
    manejado(evento);
});

function manejado(evento) {
    if (evento.type === "mouseover") {
        console.log(evento.type, evento.target);
    }else{
        console.log(evento.type);
    }
}
    

