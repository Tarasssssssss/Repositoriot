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
let kgTotales = 0;


tipos.forEach((tipo, i) => {
    frutas.push({
        tipo: tipo,
        precio: precio[i],
        kilos: kilos[i]
    })
})
console.log(frutas);

function mostrar() {
    let contenido = document.getElementById("menuMostrar");
    if (!botonMostrar) {
        contenido.innerHTML = `<ul>`;
        for (let i of frutas) {
            contenido.innerHTML += `<li>Tipo: ${i.tipo} - Precio: ${i.precio} - Kilos: ${i.kilos}</li>`
            kgTotales += i.kilos;
        }
        /* for(let i in frutas){
            contenido.innerHTML+=`<li>Tipo: ${frutas[i].tipo} - Precio/kg:${frutas[i].precio} - Kilos: ${frutas[i].kilos}</li>`
        } */
        contenido.innerHTML += `</ul>`
        botonMostrar = true;
    } else {
        contenido.innerHTML = "";
        botonMostrar = false;
    }
}

function anadir() {
    let contenido = document.getElementById("menuAnadir");
    if (!botonAnadir) {
        contenido.innerHTML = `<br>
        Nombre: <input type="text" name="tipo" id="tipo">
        Precio: <input type="number" name="precio" id="precio">
        Kilos: <input type="number" name="kilo" id="kilo">
        <button type="button" onclick="anadirFruta()">Añadir</button>
        `;
        botonAnadir = true;
    } else {
        contenido.innerHTML = "";
        botonAnadir = false;
    }
}

function anadirFruta() {
    let tipo = document.getElementById("tipo").value;
    let precio = parseFloat(document.getElementById("precio").value);
    let kilo = parseFloat(document.getElementById("kilo").value);
    let fruta = { tipo: tipo, precio: precio, kilos: kilo };
    frutas.push(fruta);
    anadir();

    /* if (!tipo || isNaN(precio) || isNaN(kilo)) {
        alert("Por favor, rellena todos los campos correctamente.");
        return;
    } */

    // Limpiar formulario para añadir otra fruta rápidamente
    /* document.getElementById("tipo").value = "";
    document.getElementById("precio").value = "";
    document.getElementById("kilo").value = ""; */
}

function comprar() {
    let contenido = document.getElementById("menuComprar");
    if (!botonComprar) {
        contenido.innerHTML = `<h3>Listado de frutas disponibles:</h3><ul>`
        for (let i = 0; i < frutas.length; i++) {
            contenido.innerHTML += `<li>Frutas: ${frutas[i].tipo} - Precio: ${frutas[i].precio} - Kg: ${frutas[i].kilos} - Cantidad deseada: <input type="number" id="cantidad${i}"></li>`
        }
        /* for(let [i,fruta] of frutas.entries()){
            contenido.innerHTML+=`<li>Fruta: ${fruta.tipo} - Precio: ${fruta.precio} - kg: ${fruta.kilos} - 
            Cantidad deseada: <input type="number" id="cantidad${i}"></li>`
        } */
        contenido.innerHTML += `</ul><br><button type="button" onclick="realizarCompra()">Comprar</button>`;
        botonComprar = true;
    } else {
        contenido.innerHTML = "";
        botonComprar = false;
    }


}

function realizarCompra() {
    for (let i = 0; i < frutas.length; i++) {
        let cantidad = parseFloat(document.getElementById(`cantidad${i}`).value);
        if (cantidad > frutas[i].kilos) {
            alert(`No tenemos disponible esa cantidad de ${frutas[i].tipo}. Disponemos de un stock de ${frutas[i].kilos} kg.`);
            continue;
        }
        if (cantidad <= frutas[i].kilos && cantidad > 0) {
            beneficio += (cantidad * frutas[i].precio);
            kgVendidos += cantidad;
            frutas[i].kilos -= cantidad;
            alert(`Se ha realizado la compra de ${frutas[i].tipo}. Quedan ${frutas[i].kilos} kg`);
        }
        if (frutas[i].kilos === 0) {
            alert(`Se ha eliminado la ${frutas[i].tipo}`)
            frutas.splice(i, 1);
        }
    }
    comprar();
}


function datos() {
    let contenido = document.getElementById("menuDatos");
    let kgTotales = 0;
    let media = 0;

    if (!botonDatos) {
        for (let i = 0; i < frutas.length; i++) {
            kgTotales += frutas[i].kilos;
            media += frutas[i].precio;
        }
        media = (media / frutas.length);
        contenido.innerHTML = `<ul>`;
        contenido.innerHTML += `<li> Tipos de frutas disponible: ${frutas.length}</li>`
        contenido.innerHTML += `<li> Número de kilos totales de frutas disponibles: ${kgTotales}</li>`
        contenido.innerHTML += `<li> Número de kilos vendidos: ${kgVendidos}</li>`
        contenido.innerHTML += `<li> Beneficios: ${beneficio}</li>`
        contenido.innerHTML += `<li> La media de precio por kilo es: ${media}</li>`
        contenido.innerHTML += `</ul>`;
        botonDatos = true;
    } else {
        contenido.innerHTML = "";
        botonDatos = false;
    }
}



