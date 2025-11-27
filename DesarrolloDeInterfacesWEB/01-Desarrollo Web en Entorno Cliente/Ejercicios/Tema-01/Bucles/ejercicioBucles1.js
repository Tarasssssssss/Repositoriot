const prompt = require('prompt-sync')();

let salir = false;
let opcion;
let arrayPokemon=[];

while(!salir){
    console.log("Opcion 0 salir");
    console.log("Opcion 1 Introducir un poquemon");
    console.log("Opcion 2 Modificar poquemon");
    console.log("Opcion 3 eliminar poquemon" ); 
    console.log("Opcion 4 mostrar todos");
    opcion=parseInt(prompt("Elija una de la siguientes opciones: "));
    switch(opcion){
        case 1: 
            let nuevoPokemon={nombre:(prompt("Introduce el nombre: ")),
                            raza:(prompt("introduce la raza: ")),
                            poder:(prompt("Introduce el poder: ")),
                            vida:(prompt("introduce la vida: "))};
            arrayPokemon.push(nuevoPokemon);
            console.log("Pokemon añadido.");
        break;
        
        case 2:
            let nombreModificar = prompt("Introduce el nombre del pokemon: ");
            let pokemonModificar = false;
            for(let i=0; i<arrayPokemon.length;i++){
                if(arrayPokemon[i].nombre === nombreModificar){
                    pokemonModificar=true;
                    console.log("Se ha encontrado el pokemon, que parámetro quiere cambiar.");
                    let opcion1;
                    let salir1=false;
                    while(!salir1){
                        console.log("Opcion 0 salir");
                        console.log("Opcion 1 Modificar raza");
                        console.log("Opcion 2 Modificar poder");
                        console.log("Opcion 3 Modificar salud" ); 
                        opcion1=parseInt(prompt("Elija que opción quiere modificar: "));
                            switch(opcion1){
                                case 1:
                                    arrayPokemon[i].raza = prompt("Introduce la nueva raza: ");
                                    console.log("Se ha modificado el parámetro correctamente.");
                                    salir1=true;
                                break;

                                case 2:
                                    arrayPokemon[i].poder = prompt("Introduce el nuevo poder: ");
                                    console.log("Se ha modificado el parámetro correctamente.");
                                    salir1=true;
                                break;

                                case 3:
                                    arrayPokemon[i].vida = prompt("Introduce la nueva vida: ");
                                    console.log("Se ha modificado el parámetro correctamente.");
                                    salir1=true;
                                break;

                                case 0:
                                    console.log("No ha modificado ningún parámetro.");
                                    salir1=true;
                                break;

                                default:
                                    console.log("Error, opción incorrecta.");
                                break;
                            }
                    }
                }
            }if(!pokemonModificar){
                console.log("El pokemon no se encuentra.")
            }
        break;

        case 3:
            let nombreEliminar = prompt("Introduce el nombre del pokemon: ");
            let pokemonEliminar = false;
            for(let i=0; i<arrayPokemon.length;i++){
                if(arrayPokemon[i].nombre === nombreEliminar){
                    pokemonEliminar=true;
                    arrayPokemon.splice(i,1);
                    console.log("Pokemon eliminado correctamente.");
                    break;
                }
            }if(!pokemonEliminar){
                console.log("No se encuentra el pokemon.");
            }
        break;

        case 4:
            console.log("Listado de pokemons.")
            for(let clave in arrayPokemon){
                console.log(arrayPokemon[clave]);
            }
        break;

        case 0:
            console.log("Saliendo de la app...")
            salir=true;
        break;

        default:
            console.log("Error, opción incorrecta.");
        break;
    } 
}