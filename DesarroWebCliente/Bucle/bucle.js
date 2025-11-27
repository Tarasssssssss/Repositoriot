/*let salir = false;
let op = prompt();
while(!salir){
    if(op == 0)
        salir = true;
}*/

let array = [12, 3, 3, 312, 23];
for(let pos = 0; pos < array.length; pos++){
    for(let posj = 0; posj < array.length; posj++){
        console.log(array[pos][posj]);
    }
}

let array1 = [{nombre: "Jose", edad: 22}, {nombre: "Jose1", edad: 24} ];
for(let usuario of array1) {
    console.log(array1[usuario]);
}

for(let [clave, valor] of Object.entries(array1)){
    console.log("La clave " + clave + "El valor es " + valor);
}