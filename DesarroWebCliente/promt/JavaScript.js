// Importamos el paquete 'prompt-sync'
const prompt = require('prompt-sync')();

// Pedimos la entrada al usuario. El programa se detiene aquí.
//const nombre = prompt('¿Cómo te llamas? ');

// El programa continúa solo después de que el usuario introduce el valor
//console.log(`Hola, ${nombre}!`);

// Apartado A
let pedido = ["pizza", "ensalada", "refresco"];
let plato = prompt("Escribe que plato deseas añadir");
pedido.push(plato);
console.log(pedido);
pedido.shift();
console.log(pedido);
pedido.unshift("pan de ajo");
console.log(pedido);
console.log(pedido.length);

// Apartado B
let indice = prompt("Introduce indice");
let nuevoPlato = prompt("Introduce nuevo plato");
pedido[indice] = nuevoPlato;
console.log(pedido);
pedido.splice(1, 0, "postre");
console.log(pedido);
pedido.shift();
pedido.shift();
console.log(pedido);

// Apartado C

