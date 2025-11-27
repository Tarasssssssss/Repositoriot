const nombre = document.getElementById("nombre");
const apellidos = document.getElementById("apellidos");
const radios = document.getElementsByName("radio");

function enviar(){
let 

    console.log("click");
    for(radio of radios){
        console.log(radio);
        if(radio.checked){
            console.log(radio.value);
        }
    }
}
