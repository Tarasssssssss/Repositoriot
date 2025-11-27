const prompt = require('prompt-sync')();

let estudiantes = ['Ana García', 'Luis Pérez', 'María López', 'Juan Martín', 'Carmen Ruiz', 'Pedro Sanchez'];
let calificaciones = [
  [8.5, 7.2, 9.0, 6.8, 8.1],  // Ana García
  [6.0, 5.5, 7.0, 8.2, 6.5],  // Luis Pérez
  [9.2, 8.8, 9.5, 9.0, 8.7],  // María López
  [4.5, 6.0, 5.2, 7.1, 5.8],  // Juan Martín
  [7.8, 8.1, 7.5, 8.0, 7.9],  // Carmen Ruiz
  [3.2, 4.8, 5.1, 6.2, 4.5]   // Pedro Sánchez
];
let asignaturas = ['Matemáticas', 'Lengua', 'Inglés', 'Historia', 'Ciencias'];

// 1 - CREAR UNA FUNCION datosUnificados();

const curso=[];
function datosUnificados(estudiantes,calificaciones,asignaturas){
    
    for (let i=0; i<estudiantes.length;i++){
        curso.push({estudiante:estudiantes[i]});
        
       for(let j=0; j<asignaturas.length;j++){
        curso.push({asignatura:asignaturas[j],calificacion:calificaciones[i][j]});  
       }
    }
}

datosUnificados(estudiantes,calificaciones,asignaturas);
//console.log(curso);
console.log(curso[0][0]);

// 2 - MOSTRAR DATOS BÁSICOS

// Función mostrarDatosClase(): Muestra información general de la clase:
// Número total de estudiantes
// Número de asignaturas
// Lista de estudiantes numerada
// Lista de asignaturas

/* function mostrarDatosClase(){
    console.log("Número total de estudiantes: "+estudiantes.length);
    console.log("Número total de asignaturas: "+asignaturas.length);
    console.log("Lista de estudiantes: ");
    for(let i=0; i<estudiantes.length;i++){
        console.log(`${i+1} - ${estudiantes[i]}`);
    }
    console.log("Lista de asignaturas: ");
    for(let i = 0; i<asignaturas.length;i++){
        console.log(`${i+1} - ${asignaturas[i]}`);
    } 
        }

mostrarDatosClase(curso);

// Función mostrarCalificacionesEstudiante(Estudiante):
// Muestra todas las calificaciones de un estudiante específico
// Formato: “Asignatura: Calificación”

let buscarEstudiante= prompt("Introduce el nombre del estudiante para ver sus calificaciones: ");
function mostrarCalificacionesEstudiante(buscarEstudiante){
    let estudianteEncotrado = false;
    console.log("Buscando a: "+buscarEstudiante);
    for(let i=0; i<curso.length;i++){
        if(buscarEstudiante===curso.estudiante[i]){
            console.log(`${curso.asignatura[i]}: ${curso.calificacion}`);
        }
    }
}

mostrarCalificacionesEstudiante(); */