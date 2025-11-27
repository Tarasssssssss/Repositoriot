const prompt = require('prompt-sync')();

let libro ={titulo:prompt('Introduce el titulo: '),
            isbn:prompt('Introduce el ISBN: '),
            ano:parseInt(prompt('Introduce el año: '))};
console.log(libro.titulo);
console.log(libro['isbn']);
libro.disponible=true;
console.log(libro);