const div=document.getElementById("div1");
div.addEventListener("click",(event)=>{
    manejador(event);
})

div.addEventListener("mouseover",(event)=>{
    manejador(event);
})


function manejador(evento){
    console.log(evento.type);
    if(evento.type=="mouseover"){
        console.log(evento.clientX, evento.clientY)
    }else{
        console.log(evento.type)
    }
}


/* botonJugador.data-indice=i;

const indice = event.target.data-indice; 


descuentos, eliminar*/