let contador = 0;
function primeraFuncion(){
    console.log("Ha echo click" + contador);
    contador++;
}

function sumar(num1, num2, num3){
    console.log(num1 + num2 + num3 + contador);
}

function quiensoy(obj){
    console.log("quien ha hechi clickm " + obj.value);
}