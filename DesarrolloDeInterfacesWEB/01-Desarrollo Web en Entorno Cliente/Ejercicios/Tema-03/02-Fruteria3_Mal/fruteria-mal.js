let frutas = ["Manzanas", "Peras", "Ciruelas", "Melones", "Sandía"];
let precio = [3, 2, 4, 3, 3];
let kilos = [200, 200, 200, 200, 200];
let mostrarBoton = false;
let botonComprar = false;
let botonAnadir = false;
let botonDatos = false;
let beneficio = 0;
let kilosVendidos = 0;



function mostrar() {
    const mostrarFrutas = document.getElementById("mostrarFrutas");
    if (!mostrarBoton) {
        mostrarFrutas.innerHTML = "<h2>Listado de frutas</h2><ul>";

        for (let i = 0; i < frutas.length; i++) {
            mostrarFrutas.innerHTML += `<li>Tipo: ${frutas[i]} - Precio: ${precio[i]} Kilos: ${kilos[i]}</li>`;
        }
        mostrarFrutas.innerHTML += "</ul>";
        mostrarFrutas.innerHTML += `<p>Beneficio: ${beneficio} €</p>`;
        mostrarBoton = true;
    } else {
        mostrarFrutas.innerHTML = "";
        mostrarBoton = false;
    }
}

function mostrarFormulario() {

    let contenido = document.getElementById("anadir");
    if (!botonAnadir) {
        contenido.innerHTML = `
    <br>
    Tipo: <input type="text" name="tipo" id="tipo"><br>
    Precio/Kg: <input type="number" name="valor" id="valor"><br>
    Kilos: <input type="number" name="peso" id="peso"><br>
    <button type="button" onclick=anadirFruta()>Añadir</button>
    `;
        botonAnadir = true;
    } else {
        contenido.innerHTML ="";
        botonAnadir = false;
    }
}

function anadirFruta() {
    let tipo = document.getElementById("tipo").value;
    let valor = parseFloat(document.getElementById("valor").value);
    let peso = parseFloat(document.getElementById("peso").value);

    frutas.push(tipo);
    precio.push(valor);
    kilos.push(peso);

    document.getElementById("anadir").innerHTML = "";

}

function comprar() {
    let contenido = document.getElementById("menuComprar");
    if (!botonComprar) {
        contenido.innerHTML = `<ul>`
        for (let i in kilos) {
            if (kilos[i] > 0) {
                contenido.innerHTML += `<li>Fruta: ${frutas[i]} - Precio: ${precio[i]} - Kilos disponibles:${kilos[i]}: <input type="number" name="kgComprados${i}" id="kgComprados${i}"><button onclick=comprarFruta(${i})>Comprar</button>
            <div id="mod-${i}"></div>
            </li>`
            }else{
                contenido.innerHTML += `<p>Se ha eliminado la ${frutas[i]}, no queda stock</p>`
                frutas.splice(i, 1);
                precio.splice(i,1);
                kilos.splice(i,1);
            }
        }
        contenido.innerHTML += `</ul>`
        botonComprar = true;
    } else {
        contenido.innerHTML = "";
        botonComprar = false;
    }

}

function comprarFruta(num) {
    let cantidad = parseFloat(document.getElementById(`kgComprados${num}`).value);
    let div = document.getElementById(`mod-${num}`);
    if (cantidad < 0) {
        div.innerHTML = `<p style="color:red;">Introduce una cantidad válida</p>`
        return;
    }
    if (cantidad > kilos[num]) {
        alert("No queda suficiente stock");
    } else {
        kilosVendidos += cantidad;
        beneficio += cantidad * precio[num];
        kilos[num] -= cantidad;
        div.innerHTML = `Compra realizada - Quedan ${kilos[num]} de ${frutas[num]}: beneficio de: ${beneficio}`;
    }
}

function datos(){
    let media=0;
    let kg=0;
    let contenido = document.getElementById("mostrarDatos");
    if(!botonDatos){
        for(let i in frutas){
        kg += kilos[i];
        media +=precio[i]; 
    }
    media= media/frutas.length;
    contenido.innerHTML=`<ul>`;
    contenido.innerHTML+=`<li> Tipos de frutas disponible: ${frutas.length}</li>`
    contenido.innerHTML+=`<li> Número de kilos totales de frutas disponibles: ${kg}</li>` 
    contenido.innerHTML+=`<li> Número de kilos vendidos: ${kilosVendidos}</li>`
    contenido.innerHTML+=`<li> Beneficios: ${beneficio}</li>`
    contenido.innerHTML+=`<li> La media de precio por kilo es: ${media}</li>`
    contenido.innerHTML+=`</ul>`;
    botonDatos=true;
    }else{
        contenido.innerHTML="";
        botonDatos=false;
    }
    
}

