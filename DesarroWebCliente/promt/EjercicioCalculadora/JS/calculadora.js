let num1 = "";
let num2 = "";
let operador = "";
let resultado = false; 

function guardarNumero(num){
    if(resultado){
        num1 = "";
        num2 = "";
        operador = "";
        resultado = false;
    }

    if(!operador){
        num1 += num;
        console.log("Primer numero:", num1);
    } else {
        num2 += num;
        console.log("Segundo numero:", num2);
    }
}

function operacion(opero){
    if(num1) {
        operador = opero;
        console.log("Operador:", operador);
    }
}

function calcular(res){
    switch(operador){
        case "+": 
          res = num1 * 1 + num2 * 1;
          console.log("El resultado de la suma es " + res);
          break;
        case "-": 
          res = num1 * 1 - num2 * 1; 
          console.log("El resultado de la resta es " + res);
            break;
        case "*": 
          res = num1 * 1 * (num2 * 1);
          console.log("El resultado de la multiplicaciòn es " + res); 
          break;
        case "/": 
          res = num1 * 1 / (num2 * 1); break;
          console.log("El resultado de la division es " + res);
        default: 
          console.log("No has seleccionado la operación");
          return;
    }
    num1 = res + "";
    num2 = "";
    operador = "";
    resultado = true;
}