//En este ejercicio debe calcular si u alumno si aprueba o suspende y que calificación final tiene:
// Tendra 3 botones, introducir nota examen, otro botón introducir nota practicas calcular calificación.
// 
// El botón nota examen recogerá la nota del examen con un prompt
// El boton nota practica recoge la nota del examen 
// El boton calcular calificacion hara lo siguiente
// Si falta una de las dos notas mostrara falta la nota de examen o la nota de practicas, la que falte.
// Sino Calculara la nota el examen vale un 60% y la practica un 40 y la nota final sera lo siguiente
// 9-10: Sobresaliente
// 7-8.9: Notable
// 6-6.9: Bien
// 5-5.9: Suficiente
// 0-4.9: Insuficiente
// Mostrara la nota y el resultado
let notaTe;
let notaPrac;
let notaFinal;

function notaTeoria(){
    notaTe = parseInt(prompt("Introduce nota de la teoría"));
}
function notaPractica(){
    notaPrac = parseInt(prompt("Introduce nota de la práctica"));
}
function calificacion(){
    if(notaTe.trim==null){
        alert("Falta nota teórica.");
    }else if(notaPrac.trim==null){
        alert("Falta la nota práctica");
    }else{
        notaFinal=(notaTe*0.6)+(notaPrac*0.4);
        if(notaFinal<5){
            alert("Insuficiente");
        }else if(notaFinal<6){
            alert("Suficiente");
        }else if(notaFinal<7){
            alert("Bien");
        }else if(notaFinal<9){
            alert("Notable");
        }else{
            alert("Sobresaliente"+notaFinal);
        }
    }
}

