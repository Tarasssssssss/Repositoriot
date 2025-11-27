const colores = ["red", "green", "aqua", "yellow", "white", "orange", "darkblue"];
let indiceboton = [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0];

function quienSoy(boton){
    boton.style.backgroundColor = colores[indiceboton[parseInt(boton.id.replace("boton",""))]];
    if(indiceboton[parseInt(boton.id.replace("boton",""))]===colores.length-1){
        indiceboton[parseInt(boton.id.replace("boton",""))]=0;
    }else{
        indiceboton[parseInt(boton.id.replace("boton",""))]++;
    }
    console.log(boton.value);
    /* const numeroString = boton.innerText;
    const numeroInt = parseInt(numeroString);
    console.log(numeroString);
    console.log(numeroInt); */
}


function reset() {
    const botones = document.getElementsByClassName("boton");
    for (let i = 0; i < botones.length; i++) {
        botones[i].style.backgroundColor = "";
        indiceboton[i] = 0;
    }
}

