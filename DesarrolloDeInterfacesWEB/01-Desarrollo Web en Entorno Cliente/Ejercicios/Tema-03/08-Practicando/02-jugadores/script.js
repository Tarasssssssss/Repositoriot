//Usamos DOMContentLoaded para esperar a que el DOM esté completamente cargado antes de agregar los eventos
document.addEventListener("DOMContentLoaded", function () {
    // Obtener el botón de añadir jugador
    const btnAnadir = document.getElementById("btn-anadir");
    // Obtener el botón de mostrar jugadores
    const btnMostrar = document.getElementById("btn-mostrar");

    // Agregar el evento de añadir jugador al botón
    btnAnadir.addEventListener("click", anadirJugador);

    // Agregar el evento de mostrar jugadores al botón
    btnMostrar.addEventListener("click", listarJugadores);
});

let botonListar = false;

const jugadores = [{ equipo: "Barcelona", nombre: "Pedri", goles: 3, amarillas: 3, rojas: 1 }, { equipo: "Real Madrid", nombre: "Carvajal", goles: 3, amarillas: 3, rojas: 1 }, { equipo: "Barcelona", nombre: "Cubarsí", goles: 3, amarillas: 3, rojas: 1 }, { equipo: "Alcorcón", nombre: "Llorente", goles: 3, amarillas: 3, rojas: 1 }, { equipo: "Barcelona", nombre: "Lewandowsky", goles: 15, amarillas: 3, rojas: 2 }];

function anadirJugador() {
    const equipo = document.getElementById("equipo").value;
    const nombre = document.getElementById("jugador").value;
    const goles = document.getElementById("goles").value;
    const amarillas = document.getElementById("tarj-ama").value;
    const rojas = document.getElementById("tarj-roja").value;
    const jugador = {
        equipo: equipo,
        nombre: nombre,
        goles: goles,
        amarillas: amarillas,
        rojas: rojas
    };

    jugadores.push(jugador);
    document.getElementById("formJug").reset();
    estadisticas();
}


function listarJugadores() {
    let listaJugadores = document.getElementById("listar");
    if (botonListar) {
        listaJugadores.innerHTML = "";
        botonListar = false;
    } else {
        listaJugadores.innerHTML = "<h3>Listado de jugadores </h3><ul>";
        for (let i = 0; i < jugadores.length; i++) {
            const jugador = jugadores[i];
            listaJugadores.innerHTML += `<li>Nombre: ${jugador.nombre} - Equipo: ${jugador.equipo} - Goles: ${jugador.goles} - Amarillas: ${jugador.amarillas} - Rojas: ${jugador.rojas}</li>
        `;
        }
        listaJugadores.innerHTML += `</ul>`;
        botonListar = true;
    }
}

function estadisticas() {
    let contenido = document.getElementById("estadisticas");
    let nombreEquipo = [];
    let contGoles = 0;
    let contAma = 0;
    let contRoj = 0;
    for (let i = 0; i < jugadores.length; i++) {
        let jugador = jugadores[i];
        if (!nombreEquipo.includes(jugador.equipo)) {
            nombreEquipo.push(jugador.equipo)
        }
        contGoles += parseInt(jugador.goles)
        contAma += parseInt(jugador.amarillas)
        contRoj += parseInt(jugador.rojas)
    }


    contenido.innerHTML = "<h3>Estadísticas</h3><ul>";
    contenido.innerHTML += `
    <ul>
        <li>Número total de jugadores: ${jugadores.length}</li>
        <li>Número total de equipos:${nombreEquipo.length} </li>
        <li>Total de goles: ${contGoles}</li>
        <li>Total tarjetas amarillas: ${contAma}</li>
        <li>Total tarjetas rojas: ${contRoj}</li>
    </ul><br>`

    for (let i = 0; i < jugadores.length; i++) {
        const jugador = jugadores[i];
        contenido.innerHTML += `<li>Nombre: ${jugador.nombre} - Equipo: ${jugador.equipo} - Goles: ${jugador.goles} - Amarillas: ${jugador.amarillas} - Rojas: ${jugador.rojas} --- <button type="button" id="eliminar-${i}">Eliminar</button></li> 
        `;
    }
    contenido.innerHTML += `</ul>`;

    for (let i = 0; i < jugadores.length; i++) {
        const eliminarBtn = document.getElementById(`eliminar-${i}`);
        if (eliminarBtn) {
            eliminarBtn.addEventListener("click", function () {
                eliminar(i);
            });
        }
    }
}

function eliminar(i) {
    jugadores.splice(i, 1);
    estadisticas();
    if (botonListar) {
        listarJugadores();
        botonListar = false;
    }
}

estadisticas();
