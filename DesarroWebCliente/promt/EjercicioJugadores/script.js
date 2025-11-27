const formulario = document.getElementById("formulario");
const jugadores = [];

formulario.addEventListener("submit", (event) => {
    event.preventDefault();

    const equipo = document.getElementById("equipo").value;
    const nombre = document.getElementById("nombre").value;
    const goles = Number(document.getElementById("goles").value);
    const amarillas = Number(document.getElementById("amarillas").value);
    const rojas = Number(document.getElementById("rojas").value);

    jugadores.push({ equipo, nombre, goles, amarillas, rojas });

    actualizarVista();
    formulario.reset();
});

function actualizarVista() {

    const datos = document.getElementById('resultado');
    datos.innerHTML = "";
    for (const jugador of jugadores) {
        datos.innerHTML += `<p> Equipo: ${jugador.equipo} - 
                                Nombre: ${jugador.nombre} - 
                                Goles: ${jugador.goles} - 
                                Tarjetas Amarillas: ${jugador.amarillas} - 
                                Tarjetas Rojas: ${jugador.rojas} </p>`;
    }

    let totalGoles = 0;
    let totalAmarillas = 0;
    let totalRojas = 0;
    let equiposUnicos = [];

    for (const jugador of jugadores) {
        totalGoles += jugador.goles;
        totalAmarillas += jugador.amarillas;
        totalRojas += jugador.rojas;
    }

    for (const jugador of jugadores) {
        if (!equiposUnicos.includes(jugador.equipo)) {
            equiposUnicos.push(jugador.equipo);
        }
    }

    const datos1 = document.getElementById('datos');
    datos1.innerHTML = '<p> Total de jugadores' + jugadores.length +
        ' - Total Equipos Diferentes: ' + equiposUnicos.length +
        ' - Total Goles: ' + totalGoles +
        ' - Total Tarjetas Amarillas: ' + totalAmarillas +
        ' - Total Tarjetas Rojas: ' + totalRojas + '</p>';

    const lista = document.getElementById('lista');
    lista.innerHTML = "";
    for (const jugador of jugadores) {
        const divJugador = document.createElement('div');
        divJugador.innerHTML = `<h2> Lista del jugador ${jugador.nombre} </h2>`;
        divJugador.innerHTML += `<ul>
                                <li> Equipo: ${jugador.equipo} </li>
                                <li> Nombre: ${jugador.nombre} </li>
                                <li> Goles: ${jugador.goles} </li>
                                <li> Tarjetas Amarillas: ${jugador.amarillas} </li>
                                <li> Tarjetas Rojas: ${jugador.rojas} </li>
                            </ul>`;
        const botonEliminar = document.createElement('button');
        botonEliminar.textContent = 'Eliminar jugador';
        botonEliminar.addEventListener('click', () => {
            const index = jugadores.indexOf(jugador);
            if (index > -1) {
                jugadores.splice(index, 1);
                actualizarVista();
            }
        });
        divJugador.appendChild(botonEliminar);
        lista.appendChild(divJugador);
    }

};
