
const prompt = require('prompt-sync')();

let opcion;
let array = [];
do{
    console.log("--- Meú principal ---");
    console.log("Opcion 0: Salir");
    console.log("Opcion 1: Introducir un poquemon");
    console.log("Opcion 2: Modificar poquemon");
    console.log("Opcion 3: Eliminar poquemon");
    console.log("Opcion 4: Mostrar todos");

    opcion = prompt("Elige una opción ");
    switch(opcion){
        case "1":
            let nombres = prompt("Introduce el nombre de poquemon ");
            let razas = prompt("Introduce la raza de poquemon ");
            let poderes = prompt("Introduce el poder de poquemon ");
            let vidas = prompt("Introduce la vida de poquemon ");
            array.push({nombre: nombres, raza: razas, poder: poderes, vida: vidas});
            console.log(array);
            break;
        case "2":
            if(array.length != 0){
                let buscar = prompt("introduce que poquemon quieres cambiar ");
                let encontrado = null;

                for (let i = 0; i < array.length; i++) {
                    if (array[i].nombre.toLocaleUpperCase === buscar.toLocaleUpperCase) {
                        encontrado = array[i];
                        let elegir = 0;
                        do {
                            console.log("Opcion 0: Salir de modificaciones");
                            console.log("Opcion 1: Cambiar Raza");
                            console.log("Opcion 2: Cambiar Poder");
                            console.log("Opcion 3: Cambiar Vida");
                            elegir = prompt("Elige que dato quieres cambiar en este poquemon ");
                            switch(elegir){
                                case "1":
                                    let razas = prompt("Introduce la raza de poquemon ");
                                    encontrado.raza = razas;
                                    console.log("Poquemon modificado");
                                    console.log(encontrado);
                                    break;
                                case "2":
                                    let poderes = prompt("Introduce el poder de poquemon ");
                                    encontrado.poder = poderes;
                                    console.log("Poquemon modificado");
                                    console.log(encontrado);
                                    break;
                                case "3":
                                    let vidas = prompt("Introduce la vida de poquemon ");
                                    encontrado.vida = vidas;
                                    console.log("Poquemon modificado");
                                    console.log(encontrado);
                                    break;
                                case "0":
                                    console.log("Fin de modificaciones");
                                    break
                                default:
                                    console.log("Opcion no valida");

                            }
                        } while(elegir != 0);

                        console.log(encontrado);
                        
                    }else{
                        console.log("Poquemon no existe");
                    }
                }
            }else{
                console.log("-------------------------------------");
                console.log("No EXISTE ningún poquemon a modificar");
                console.log("-------------------------------------");
            }


            break;
        case "3":
            if(array.length != 0){
                const eliminarPoquemon = prompt("Introduce el nombre de que poquemon quieres eliminar ");
                for (let i = 0; i < array.length; i++) {
                    if (array[i].nombre === eliminarPoquemon) {
                        array.splice(i, 1); 
                        i--; 
                        console.log("------------------");
                        console.log("Poquemon eliminado");
                        console.log("------------------");
                    }else{
                        console.log("Poquemon no Existe");
                    }
                }
            }else{
                console.log("------------------------------------");
                console.log("No EXISTE ningún poquemon a eliminar");
                console.log("------------------------------------");
            }
            break;
        case "4":
            if(array.length != 0){
                for(let i = 0; i < array.length; i++ ){
                console.log("Nombre: " + array[i].nombre + ", Raza: " + array[i].raza + ", Poder: " + array[i].poder + ", Vida: " + array[i].vida);
                }
            }else{
                console.log("-------------------------");
                console.log("No EXISTE ningún poquemon");
                console.log("-------------------------");
            }
            break;
        case "0":
            console.log("FIN DE JUEGO");
            break;
        default:
            console.log("Opcion no valida");
    }
} while(opcion != 0);