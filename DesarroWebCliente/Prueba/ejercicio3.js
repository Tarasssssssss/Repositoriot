let notaExamen=prompt("Introduce tu nota del examen");
let notaPractica=prompt("Introduce tu nota de la practica");

function calcular(){
    console.log(notaExamen)
    if(notaExamen == "" || notaPractica == ""){
        console.log("Falta una de las notas")
    }else{
        let res;
        res = (notaExamen * 0.6) + (notaPractica * 0.4);
        console.log(res);
        if(res < 5){
            console.log("Insuficiente");
        }else if(res < 6){
            console.log("Suficiente");
        }else if(res < 7){
            console.log("Bien");
        }else if(res <= 8 ){
            console.log("Notable");
        }else if(res <= 10){
            console.log("Sobresaliente");
        }  
        
    }
}