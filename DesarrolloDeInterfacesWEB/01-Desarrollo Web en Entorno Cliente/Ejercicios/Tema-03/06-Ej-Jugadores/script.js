const jugadores = [
    { equipo: "Alcorcón", nombre: "Llorente", goles: 4, amarillas: 2, rojas: 0 },
    { equipo: "Real Madrid", nombre: "Valverde", goles: 5, amarillas: 5, rojas: 0 },
    { equipo: "Real Madrid", nombre: "Militao", goles: 1, amarillas: 3, rojas: 0 },
    { equipo: "Alcorcón", nombre: "Navarro", goles: 2, amarillas: 2, rojas: 1 },
];
let botonListar = false;

function anadirJugador() {
    const nomEquipo = document.getElementById("equipo");
    const nomJugador = document.getElementById("jugador");
    const goles = document.getElementById("goles");
    const numAmarillas = document.getElementById("tarj-ama");
    const numRojas = document.getElementById("tarj-roja");
    const nuevoJugador = { equipo: nomEquipo.value, nombre: nomJugador.value, goles: goles.value, amarillas: numAmarillas.value, rojas: numRojas.value };
    jugadores.push(nuevoJugador);
    console.log(jugadores);
    nomEquipo.value = "";
    nomJugador.value = "";
    goles.value = "";
    numAmarillas.value = "";
    numRojas.value = "";
    estadisticas();
}

function listar() {
    let contenido = document.getElementById("listar");
    if (botonListar) {
        contenido.innerHTML = "";
        botonListar = false;
    } else {
        contenido.innerHTML = `<h3>Lista de jugadores</h3><ul>`
        for (let i = 0; i < jugadores.length; i++) {
            contenido.innerHTML += `<li>Equipo: ${jugadores[i].equipo} - Jugador: ${jugadores[i].nombre} - Número de Goles: ${jugadores[i].goles} - Tarjetas Amarillas: ${jugadores[i].amarillas} - Tarjetas Rojas: ${jugadores[i].rojas}</li>`;
        }

        /* --- CON FOR OF ---
         for (const jugador of jugadores) {
            console.log(jugador.nombre);
        } */

        /* --- CON FOREACH ---
         jugadores.forEach((jugador, i) => {
            console.log(`${i + 1}. ${jugador.nombre}`);
        }); */

        contenido.innerHTML += `</ul>`
        botonListar=true;
    }
}

function estadisticas() {
    let contenido = document.getElementById("estadisticas");
    contenido.innerHTML = "";
    let totalGoles = 0;
    let totalTarjAma = 0;
    let totalTarjRoja = 0;
    let equipos = [];


    contenido.innerHTML = `<h3>Estadísticas</h3><ul>`
    for (let i = 0; i < jugadores.length; i++) {
        nombreEquipo = jugadores[i].equipo;
        totalGoles += parseInt(jugadores[i].goles);
        totalTarjAma += parseInt(jugadores[i].amarillas);
        totalTarjRoja += parseInt(jugadores[i].rojas);
        if (!equipos.includes(nombreEquipo)) {
            equipos.push(nombreEquipo);
        }
    }
    contenido.innerHTML += `<li>Número total de jugadores: ${jugadores.length}</li>`;
    contenido.innerHTML += `<li>Número total de equipos: ${equipos.length}</li>`;
    contenido.innerHTML += `<li>Número total de goles: ${totalGoles}</li>`;
    contenido.innerHTML += `<li>Número total de amarillas: ${totalTarjAma}</li>`;
    contenido.innerHTML += `<li>Número total de rojas: ${totalTarjRoja}</li>`;
    contenido.innerHTML += `</ul><hr>`
    contenido.innerHTML += `<h3>Jugadores</h3><ul>`

    for (let i = 0; i < jugadores.length; i++) {
        let jugador = jugadores[i];
        contenido.innerHTML += `<li>Equipo: ${jugador.equipo} - Nombre: ${jugador.nombre} - Goles: ${jugador.goles} - Amarillas: ${jugador.amarillas} - Rojas: ${jugador.rojas} ----- <button type="button" onclick="eliminar(${i})">Eliminar</button></li>`
    }
    contenido.innerHTML += `</ul>`;
}

function eliminar(i) {
    jugadores.splice(i, 1);
    estadisticas();
    if(botonListar){
        listar();
        botonListar=false;
    }
}


estadisticas();