/* let persona=["jose", 20, "+345555555", "Calle san benito"];
let personas=[]
personas.push(persona);
//nombre, edad, telefono, direccion
console.log(personas[0][0]);


let personaObjeto={nombre:"jose",
    edad: 20, 
    telefono:"+345555555", 
    direccion:"Calle san benito"};

let personasObjt=[]
personasObjt.push(personaObjeto);
console.log(personasObjt[0].nombre); */

const prompt = require('prompt-sync')();

let jugadorFutbol1={nombre:prompt('Introduce el nombre: '),dorsal:parseInt(prompt('Introduce el dorsal: ')),posicion:prompt('Introduce la posición: '),numGoles:parseInt(prompt('Introduce el número de goles: ')),numTarjetas:parseInt(prompt('Introduce el número de tarjetas: '))};
let jugadorFutbol2={nombre:prompt('Introduce el nombre: '),dorsal:parseInt(prompt('Introduce el dorsal: ')),posicion:prompt('Introduce la posición: '),numGoles:parseInt(prompt('Introduce el número de goles: ')),numTarjetas:parseInt(prompt('Introduce el número de tarjetas: '))};
let jugadorFutbol3={nombre:prompt('Introduce el nombre: '),dorsal:parseInt(prompt('Introduce el dorsal: ')),posicion:prompt('Introduce la posición: '),numGoles:parseInt(prompt('Introduce el número de goles: ')),numTarjetas:parseInt(prompt('Introduce el número de tarjetas: '))};

let jugadoresFutbol=[];
jugadoresFutbol.push(jugadorFutbol1,jugadorFutbol2,jugadorFutbol3);

console.log(jugadoresFutbol);

Object.entries(jugadoresFutbol);

