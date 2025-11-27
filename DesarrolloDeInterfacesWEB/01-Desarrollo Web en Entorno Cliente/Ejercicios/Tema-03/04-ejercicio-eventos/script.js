/* setTimeout(funcion, 10000); */


const div=document.getElementById("contenedor");
let contador=0;

let boton1 =document.createElement("button");
let boton2 =document.createElement("button");
let boton3 =document.createElement("button");

boton1.innerText= Math.floor(Math.random() * 10000);
boton2.innerText= Math.floor(Math.random() * 10000);
boton3.innerText= Math.floor(Math.random() * 10000);

document.body.appendChild(boton1);
document.body.appendChild(boton2);
document.body.appendChild(boton3);
document.body.appendChild(div);

function funcion(num){
    if(num%2===0){
        contador+=1;
    }else{
        contador-=1;
    }
}