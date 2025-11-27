// === ARRAYS BIDIMENSIONALES ===

// Crear matriz
let matriz = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

console.log("Acceso matriz[0][1]:", matriz[0][1]);

// Modificar
matriz[1][2] = 99;

// Añadir fila
matriz.push([10, 11, 12]);

// Añadir columna
for (let fila of matriz) fila.push(0);

// Eliminar fila
matriz.splice(1, 1);

// Eliminar columna índice 2
for (let fila of matriz) fila.splice(2, 1);

// Recorrer matrizor (let i = 0; i < matriz.length; i++) {
    for (let j = 0; j < matriz[i].length; j++) {
        console.log(`Fila ${i}, Columna ${j}: ${matriz[i][j]}`);
    }


// === OBJETOS (DICCIONARIOS CLAVE-VALOR) ===
let persona = {
    nombre: "Juan",
    edad: 20,
    ciudad: "Madrid"
};

console.log(persona.nombre);
persona.altura = 180; // añadir
persona.edad = 21; // modificar
delete persona.ciudad; // eliminar

// Recorrer objeto
for (let clave in persona) console.log(`${clave}: ${persona[clave]}`);

// === ARRAY DE OBJETOS ===
let personas = [
    { nombre: "Ana", edad: 25 },
    { nombre: "Luis", edad: 30 }
];

personas.push({ nombre: "Carla", edad: 22 }); // añadir

let encontrado = personas.find(p => p.nombre === "Luis");
console.log("Encontrado:", encontrado);

let mayores = personas.filter(p => p.edad >= 25);
console.log("Mayores de 25:", mayores);

personas.splice(1, 1); // eliminar a Luis

// === MATRIZ DE OBJETOS ===
let tablero = [
    [ { tipo: "agua", valor: 0 }, { tipo: "tierra", valor: 1 } ],
    [ { tipo: "fuego", valor: 3 }, { tipo: "aire", valor: 2 } ]
];

console.log(tablero[1][0].tipo); // fuego
tablero[0][1].valor = 10;
