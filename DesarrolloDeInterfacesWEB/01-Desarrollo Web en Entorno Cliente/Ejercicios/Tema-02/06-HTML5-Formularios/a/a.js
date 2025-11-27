let contador=0
const div=document.getElementById("contenedor")

let boton1 =document.createElement("button")
boton1.innerText="Pulsa aquí"
boton1.onclick=()=>{
    prueba(contador)
}

div.appendChild(boton1)

function prueba(cont){
    console.log(`Hace click ${cont}`)
    contador++
}