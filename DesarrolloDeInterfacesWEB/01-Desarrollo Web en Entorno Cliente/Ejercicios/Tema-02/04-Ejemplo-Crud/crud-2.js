const nombre = document.getElementById("nombre");
const posicion = document.getElementById("posicion");
const numGoles = document.getElementById("numGoles");
const resultado = document.getElementById("resultado");

let jugadores =[["nombre prueba", "posicion prueba", 10]];

function anadirJugador(){
    console.log("funciona");
    jugadores.push([nombre.value, posicion.value, parseInt(numGoles.value)]);
    console.log(jugadores);
}

function mostrar(){
    let cadena= `<ul>`
    for (let indice in jugadores){
        cadena +=`<li>Jugador: ${jugadores[indice][0]} - Posición: ${jugadores[indice][1]} - Número de goles: ${jugadores[indice][2]}.
        <button onclick=eliminar(${indice})>Eliminar</button>
        <button onclick=modificar(${indice})>Modificar</button>
        <div id=mod-${indice}></div>
        </li>`
    }
    cadena+=`</ul>`;
    resultado.innerHTML=cadena;
}

function eliminar(num){
    jugadores.splice(num,1);
    mostrar();
}

function modificar(num){
const div = document.getElementById(`mod-${num}`);
let texto=`
<br>
    Nombre Jugador: <input type="text" class="nombreMOD" id="nombreMOD"><br>
    Posicion: <input type="text" class="posicionMOD" id="posicionMOD"><br>
    número de goles: <input type="number" class="numGolesMOD" id="numGolesMOD"><br>
    <button onclick="guardarCambios(${num})">Guardar Cambios</button>
`
div.innerHTML=texto;

}

function guardarCambios(num){
jugadores[num]=[document.getElementById("nombreMOD").value,document.getElementById("posicionMOD").value,parseInt(document.getElementById("numGolesMOD").value)];
mostrar();
}