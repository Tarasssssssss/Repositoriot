const nombre = document.getElementById("nombre");
const apellido = document.getElementById("apellido");
const radios = document.getElementsByName("edad")

function enviar() {
   let check= document.querySelector('input[name="edad"]:checked');
    console.log(check.value);
    /* for (let radio of radios) {
        console.log(radio)
        if (radio.checked) {
            console.log(radio.value);
            
        }
    } */
}



    /* if (nombre.value === "NONAME") {
        console.log("Sin nombre");
    } else {
        console.log(`nombre ${nombre}, apellido ${apellido}`);
    } */


