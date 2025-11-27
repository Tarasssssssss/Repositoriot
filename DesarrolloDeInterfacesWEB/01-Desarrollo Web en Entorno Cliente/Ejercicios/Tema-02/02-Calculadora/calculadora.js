let operador1='';
let operador2='';
let operacion="";
let resultado=null;

function operar(num){
    if(operacion===""){
        operador1+=num
        console.log(operador1)
    }else{
        operador2+=num
        console.log(operador2)
    }
}

function simboloOperacion(simbolo){
    if(simbolo==='+'||simbolo==='-'||simbolo==='*'||simbolo==='/'){
        operacion=simbolo;
        console.log(operacion);
    }
}

function res(){
    console.log({operador1,operacion,operador2})
    if(operador1===""||operacion===""||operador2===""){
        console.log("Ha ocurrido un error.");
        return;
    }else{
        const num1 = parseFloat(operador1);
        const num2 = parseFloat(operador2);
        switch(operacion){
            case '+': resultado=num1+num2;
                    console.log("El resultado es:" +resultado);
                    break;
            case '-': resultado=num1-num2;
                    console.log("El resultado es:" +resultado);
                    break;
            case '*': resultado=num1*num2;
                    console.log("El resultado es:" +resultado);
                    break;
            case '/': if(num2===0){
                console.log("No se puede dividir por 0");
                break;
            }else{
                resultado=num1/num2;
                console.log("El resultado es:" +resultado);
                break;
            }
        }
    }
    operador1='';
    operador2='';
    operacion="";
}



