let array=[["nombre1","Angel"],["nombre2","Jose"],["nombre3","Pedro"]];


let objeto={"clave1":1,"clave2":2,"clave3":3};
for (let clave in objeto) {console.log(clave)};
for(let clace in objeto) {console.log(objeto[clave])};


let array2=[1,2,3,4,5,6,7,8,9];
for(let indice in array2) {console.log(indice)};
for(let indice in array2) {console.log(array2[indice])};



let array3=[[1,2],{clave1:"valor1",clave2:"valor2"},5,6];
for(let valor of array3) {console.log(valor)}


let array4=[{nombre:"valor1",edad:"valor2"},{nombre:"valor1",edad:"valor2"},{nombre:"valor1",edad:"valor2"}];
for (let usuario of array4){console.log(usuario.nombre)};
//for (let usuario of array4){console.log(usuario.nombre)};//Da fallos porque el FOR-OF no trabaja con Objetos.


let objeto1={clave1:1,clave2:2,clave3:3};
for(let [clave, valor] of Object.entries(objeto1));//Transforma en un array de arrays 
{console.log("La clave es" + clave+ " y el valor es "+valor)};
