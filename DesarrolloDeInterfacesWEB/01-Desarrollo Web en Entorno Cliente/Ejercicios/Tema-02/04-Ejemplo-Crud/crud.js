const nombre = document.getElementById("nombre");
const posicion = document.getElementById("posicion");
const numGoles = document.getElementById("numGoles");
const resultado = document.getElementById("resultado");

let jugadores = [["jugador prueba", "posicion prueba", 0]];

function annadir() {
    console.log("funciona");
    jug = nombre.value;
    pos = posicion.value;
    gol = parseInt(numGoles.value);
    /* OTRA FORMA - jugadores.push([nombre.value,posicion.value,parseInt(numGoles.value)]); */
    let jugador = [jug, pos, gol];
    jugadores.push(jugador);
    console.log(jugadores);
}

function mostrar() {

    let cadena = `<ul>`;
    for (let indice in jugadores) {
        cadena += `<li>El nombre es ${jugadores[indice][0]} posicion ${jugadores[indice][1]} goles ${jugadores[indice][2]}
        <button onclick=borrar(${indice})>Borrar</button>
        <button onclick=modificar(${indice})>Modificar</button>
        <div id="mod-${indice}"></div>
        </li> `;
    }
    cadena += `</ul>`;
    resultado.innerHTML = cadena;

}

function borrar(num) {
    jugadores.splice(num, 1);
    mostrar();
}

function modificar(num) {
    const div = document.getElementById(`mod-${num}`);
    let texto = `
    <br>
    Nombre: <input type="text" name="nombreMOD" id="nombreMOD"><br>
    Posición: <input type="text" name="posicionMOD" id="posicionMOD"><br>
    Numero de goles: <input type="number" name="numGolesMOD" id="numGolesMOD"><br>
    `
    div.innerHTML = texto;

    jugadores[num] = [document.getElementById("nombreMOD").value, document.getElementById("posicionMOD").value, parseInt(document.getElementById("numGolesMOD").value)];
    mostrar();

}