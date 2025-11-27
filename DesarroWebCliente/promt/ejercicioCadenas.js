// Importamos el paquete 'prompt-sync'
const prompt = require('prompt-sync')();

/*// Apartado A
let nombre = prompt("Introduce tu nombre completo, inclullendo espacios al principio y final");
console.log(nombre.trim());
let mayus = console.log(nombre.toUpperCase());
let minus = console.log(nombre.toLowerCase());

// Apartado B
let aroba = prompt("Introduce tu correo electronico");
if(aroba.includes("@")){
    let usuario = aroba.split("@");
    console.log(usuario);
    console.log(usuario[0]);
    console.log(usuario[1]);
}else{
    console.log("Caracter no encontrado");
}*/

// Apartado C
let numero = prompt("Introduce tu numero de telefono");
let primero = numero.replace("-", " ");
console.log(primero);
let segundo = primero.replace("-", " ");
let cadena = "+34".concat(segundo);
console.log(cadena);

