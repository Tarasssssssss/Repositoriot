let tipos = ["Manzanas", "Peras", "Ciruelas", "Melones", "Sandía"];
let precio = [3, 2, 4, 3, 3];
let kilos = [200, 200, 200, 200, 200];
let frutas = [];
let botonMostrar = false;
let botonAnadir = false;
let botonComprar = false;
let botonDatos = false;
let kgVendidos = 0;
let beneficio = 0;

for (let i = 0; i < tipos.length; i++) {
    frutas.push({
        tipo: tipos[i],
        precio: precio[i],
        kilos: kilos[i]
    });
}

function mostrar() {
    let contenido = document.getElementById("menuMostrar");
    if (!botonMostrar) {
        contenido.innerHTML = `<h3>Listado de frutas:</h3><ul>`;
        for (let i = 0; i < frutas.length; i++) {
            contenido.innerHTML += `<li>Nombre: ${frutas[i].tipo} - Precio: ${frutas[i].precio} - Kg: ${frutas[i].kilos}</li>`
        }
        contenido.innerHTML += `</ul>`;
        botonMostrar = true;
    } else {
        contenido.innerHTML = "";
        botonMostrar = false;
    }
}

function anadir() {
    if (!botonAnadir) {
        let contenido = document.getElementById("menuAnadir");
        contenido.innerHTML += `
    Nombre: <input type="text" id="tipo">
    Precio: <input type="number" id="precio">
    Kilos: <input type="number" id="kilos">
    <button type="button" onclick="anadirFruta()">Añadir</button>
    `
        botonAnadir = true;
    } else {
        contenido.innerHTML = false,
            contenido.innerHTML = "";
    }
}

function anadirFruta() {
    let tipo = document.getElementById("tipo").value;
    let precio = parseFloat(document.getElementById("precio").value);
    let kilos = parseFloat(document.getElementById("kilos").value);
    let fruta = { tipo: tipo, precio: precio, kilos: kilos };
    frutas.push(fruta);
    anadir();
}

function comprar() {
    let contenido = document.getElementById("menuComprar");
    if (!botonComprar) {
        contenido.innerHTML = `<h3>Lista de frutas:</h3><ul>`;
        for (let i = 0; i < frutas.length; i++) {
            contenido.innerHTML += `<li>Nombre: ${frutas[i].tipo} - Precio: ${frutas[i].precio} - 
            Kg: ${frutas[i].kilos} - Comprar: <input type="number" id="cantidad${i}"</li>`
        }
        contenido.innerHTML += `</ul><br><button type="button" onclick="realizarCompra()">Comprar</button>`;
        contenido.innerHTML += `<div id="resultado"></div>`
        botonComprar = true;
    } else {
        contenido.innerHTML = "";
        botonComprar = false;
    }
}

function realizarCompra() {
    let resultado = document.getElementById("resultado");
    for (let i = 0; i < frutas.length; i++) {
        let cantidad = parseFloat(document.getElementById(`cantidad${i}`).value);
        if (cantidad > frutas[i].kilos) {
            alert(`No queda stock suficiente de ${frutas[i].tipo}, quedan: ${frutas[i].kilos}.`);
            continue;
        }
        if (frutas[i].kilos >= cantidad && cantidad > 0) {
            frutas[i].kilos -= cantidad;
            resultado.innerHTML += `La compra de ${frutas[i].kilos} de ${frutas[i].tipo} se ha realizado correctamente.<br>`
            kgVendidos += cantidad;
            beneficio += (cantidad * frutas[i].precio);
        }
        if (frutas[i].kilos === 0) {
            resultado.innerHTML += `Producto agotado ${frutas[i].tipo}.`
            frutas.splice(i, 1);
        }
    }

}

function datos() {
    let contenido=document.getElementById("menuDatos");
    let kgDisponibles = 0;
    let media = 0;
    if (!botonDatos) {
        for (let i = 0; i < frutas.length; i++) {
            kgDisponibles += frutas[i].kilos;
            media += frutas[i].precio;
        }
        media = media / frutas.length;
        contenido.innerHTML = `<ul>`;
        contenido.innerHTML += `<li> Tipos de frutas disponible: ${frutas.length}</li>`
        contenido.innerHTML += `<li> Número de kilos totales de frutas disponibles: ${kgDisponibles}</li>`
        contenido.innerHTML += `<li> Número de kilos vendidos: ${kgVendidos}</li>`
        contenido.innerHTML += `<li> Beneficios: ${beneficio}</li>`
        contenido.innerHTML += `<li> La media de precio por kilo es:${media}</li>`
        contenido.innerHTML += `</ul>`;
        botonDatos=true;
    }else{
        contenido.innerHTML="";
        botonDatos=false;
    }


}



