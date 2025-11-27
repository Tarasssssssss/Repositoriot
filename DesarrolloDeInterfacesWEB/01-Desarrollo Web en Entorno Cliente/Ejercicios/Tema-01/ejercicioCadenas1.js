// Importamos el paquete 'prompt-sync'
const prompt = require('prompt-sync')();

/* // Apartado A - Limpieza de datos básica
// El usuario introducirá su nombre completo con posibles espacios extra:
// 
// Pide al usuario que escriba su nombre completo (puede tener espacios al inicio/final)
let nombre = prompt("Escribe tu nombre: ");
// Limpia los espacios en blanco
nombreLimpio=nombre.trim();
// Convierte el nombre a mayúsculas y guárdalo en una variable
nombreMayus= nombreLimpio.toUpperCase();
// Convierte el nombre a minúsculas y guárdalo en una variable
nombreMinus = nombreLimpio.toLowerCase();
// Muestra las tres versiones del nombre (limpio, mayúsculas, minúsculas)
console.log(nombreLimpio+" "+nombreMayus+" "+nombreMinus); */


/*// Apartado B - Procesamiento de email
// Pide al usuario que introduzca su email completo:
// 
// Verifica si contiene "@"
let email=prompt("Escribe tu email");
// Si no lo contiene, muestra un mensaje de error
if(email.includes("@")){
    email1= email.split("@");
    console.log(email1);
    //console.log(email.substring(0,email.indexOf("@"))); OTRA FORMA DE HACERLO
}else{
    console.log("El email no contiene el @");
}
// Si lo contiene, separa usuario y dominio
// Muestra el nombre de usuario (antes del @)
usuario= email1.shift();
dominio = email1.pop();
console.log(usuario);
// Muestra el dominio (después del @)
console.log(dominio);*/

//-----------------------------------------------------------

/* // Apartado C - Formateo de números de teléfono
// El usuario introduce un teléfono con formato: "666-555-444"
// 
// Pide el número de teléfono al usuario
let telf = prompt("Pon el número de teléfono en el siguiente formato xxx-xxx-xxx");
// Cambia el primer guión por un espacio
let telf1 = telf.replace("-"," ");
// Cambiar el segundo guión por un espacio
let telf2 =telf1.replace("-"," ");
// Concatena el prefijo "+34 " al inicio
let pref = "+34 ";
let telfPref= pref.concat(telf2);
// Muestra el número formateado final
console.log(telfPref); */

//-----------------------------------------------------------

// Apartado D - Extracción de información
// Pide al usuario una URL completa (ej: "https://www.ejemplo.com/pagina"):
let url = "https://www.ejemplo.com/pagina";
// 
// Verifica si empieza con "https://"

if(url.includes("https://")){
     console.log("Si lo incluye");   
}
// Extrae el protocolo
let protocolo=url.substring(0,8);
// Extrae todo después del protocolo
let dominio=url.substring(8, url.length);
// Verifica si termina con ".com"
console.log(url.endsWith(".com"));
// Muestra toda la información extraída
console.log(protocolo);
console.log(dominio);
//-----------------------------------------------------------

// Apartado E - Procesamiento avanzado de texto
// El usuario introduce una frase con palabras separadas por comas:
// 
// Pide al usuario que escriba 4 palabras separadas por comas (ej: "casa,perro,gato,mesa")
// Convierte en un array de palabras
// Accede a la segunda palabra del array y conviértela a mayúsculas
// Accede a la última palabra usando y muestra su longitud
// Une las palabras de nuevo pero con guiones
// Muestra el resultado final