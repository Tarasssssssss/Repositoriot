// Importamos el paquete 'prompt-sync'
const prompt = require('prompt-sync')();


 // Apartado A - Gestión básica del pedido
const array=["pizza", "ensalada", "refresco"];
const plato = prompt('Añade un plato nuevo: ');
array.push(plato);
console.log(array);
array.shift();
array.unshift("pan de ajo");
console.log(array);
console.log(array.length);

//Apartado B - Modificaciones específicas

let pos = prompt('Indica la posicion en la que añadir un nuevo plato: ');
let plato2 = prompt('Añade un plato nuevo: ');
array.splice(pos,1,plato2);
console.log(array);
array.splice(2,0,"postre");
console.log(array);
array.splice(array.length-2,2);
console.log(array);

//Apartado C - Búsqueda y copia

let plato3 = prompt('Buscar plato: ');
if (array.includes(plato3)){
    "La posición del plato es la número "+console.log(array.indexOf(plato3));
}else{
    "No existe el plato.";
}
const array2=[...array];
array2.push("cafe");
console.log(array);
console.log(array2);

//Apartado D - Arrays multidimensionales 


const pedidoCompleto = [["pizza",12],["bebida",3]];
let plato4 = prompt('Añadir plato: ');
let precio4 = parseInt(prompt('Añadir precio: '));
let nuevoPlato = [plato4,precio4];
pedidoCompleto.push(nuevoPlato);
console.log(pedidoCompleto);
console.log(pedidoCompleto[1][1]);
pedidoCompleto[0][0]="lentejas";
console.log(pedidoCompleto); 

//Apartado E - Combinación de arrays
let entrante1 = prompt('Añadir entrante 1: ');
let entrante2 = prompt('Añadir entrante 2: ');
let principal1 = prompt('Añadir principal 1: ');
let principal2 = prompt('Añadir principal 2: ');
let entrantes =[entrante1 , entrante2];
let principales =[principal1 , principal2];
let menuCompleto = [...entrantes,...principales];
let platoExtraido = menuCompleto.pop();
console.log(menuCompleto);
console.log(platoExtraido);