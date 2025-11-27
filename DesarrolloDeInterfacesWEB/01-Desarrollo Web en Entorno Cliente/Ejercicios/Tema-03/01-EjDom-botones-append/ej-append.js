/* Ejercicio de botones
En el javascript debe añadir tres botones y un div al final. 
Debe tener un variable global contador. 
Hacer una funcion que si le pasas un 1, incremente de uno en uno el contrado, si le pasas un 2 incremente de dos en dos y si le pasas un 3 incremente de 4 en 4. 
Debe añadir al div en cada click A cada boton debes asignarle la misma funcion pero con 1, con 2 y con 3 */


const div=document.getElementById("contenedor")
let contador=0

let boton1 =document.createElement("button")
let boton2 =document.createElement("button")
let boton3 =document.createElement("button")

boton1.innerText="1";
boton2.innerText="2";
boton3.innerText="3";


boton1.onclick=()=>{
    prueba(1) 
}

boton2.onclick=()=>{
    prueba(2)
}

boton3.onclick=()=>{
    prueba(3)
}

document.body.appendChild(boton1);
document.body.appendChild(boton2);
document.body.appendChild(boton3);
document.body.appendChild(div);

function prueba(num){
    if(num===1){
        contador+=1
    }else if(num===2){
        contador+=2
    }else if(num===3){
        contador+=4
    }
    div.innerText = `La suma es ${contador}`
    
}