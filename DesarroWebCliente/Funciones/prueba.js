function nombre(nombre){
    console.log("Premera function ${nombre}");
}

nombre("casa");
nombre(5);


///////////////////////////////
function sumar(num1, num2){
    return num1+num2;
}

let suma = sumar(4, 7);
console.log(suma);


////////////////////////////////
function sumar1(...numeros){
    let suma = 0;
    for(let num in numeros)
        suma+=numeros;

    return suma;
}

sumar1(2);
sumar1(2, 3, 4);



////////////////////////////////
function crearSaludo(saludo){
    return function(nombre){
        console.log("Saludo" + saludo + "Nombre" + nombre);
    };
}

console.log(crearSaludo);