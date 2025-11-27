// Array de objetos futbolistas
const futbolistas = [
    {
        nombre: "Lionel Messi",
        dorsal: 10,
        goles: 32,
        tarjetas: 2
    },
    {
        nombre: "Cristiano Ronaldo",
        dorsal: 7,
        goles: 28,
        tarjetas: 5
    },
    {
        nombre: "Neymar Jr",
        dorsal: 11,
        goles: 18,
        tarjetas: 8
    },
    {
        nombre: "Kylian Mbappé",
        dorsal: 9,
        goles: 25,
        tarjetas: 3
    },
    {
        nombre: "Erling Haaland",
        dorsal: 23,
        goles: 35,
        tarjetas: 1
    }
];

// Buscar el botón y asignarle el evento click
const botonMostrar = document.getElementById('btnMostrar');
botonMostrar.addEventListener('click', mostrarLista);

// Función mostrarLista
function mostrarLista() {
    // Localizar el div donde dibujar
    const divLista = document.getElementById('listaJugadores');
    
    // Limpiar contenido previo
    divLista.innerHTML = '';
    
    // Crear el elemento ul
    const ul = document.createElement('ul');
    
    // Recorrer el array de futbolistas
    for (let i = 0; i < futbolistas.length; i++) {
        // Crear el li para cada jugador
        const li = document.createElement('li');
        
        // Añadir los datos del jugador
        //no mostramos la tarjetas
        li.innerHTML = `
            <strong>${futbolistas[i].nombre}</strong><br>
            Dorsal: ${futbolistas[i].dorsal} | 
            Goles: ${futbolistas[i].goles} 
        `;
        
        // Crear botón para cada jugador
        const botonJugador = document.createElement('button');
        botonJugador.textContent = 'Ver Detalles';
        botonJugador.className = 'btn-jugador';
        
        // Añadir data-indice
        botonJugador.setAttribute('data-indice', i);
        
        // Asignar función flecha con event.target
        botonJugador.addEventListener('click', (event) => {
            // Obtener el índice desde data-indice
            const indice = event.target.getAttribute('data-indice');
            const jugador = futbolistas[indice];
            
            // Mostrar popup con los datos
            alert(
                `DETALLES DEL JUGADOR\n\n` +
                `Índice: ${indice}\n` +
                `Nombre: ${jugador.nombre}\n` +
                `Dorsal: ${jugador.dorsal}\n` +
                `Goles: ${jugador.goles}\n` +
                `Tarjetas: ${jugador.tarjetas}`
            );
        });
        
        // Añadir el botón al li
        li.appendChild(botonJugador);
        
        // Añadir el li al ul
        ul.appendChild(li);
    }
    
    // Añadir el ul completo al div
    divLista.appendChild(ul);
}
