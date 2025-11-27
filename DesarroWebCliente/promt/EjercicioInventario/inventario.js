const prompt = require('prompt-sync')();

let productos = ['laptop', 'mouse', 'teclado', 'monitor', 'tablet', 'auriculares'];
let cantidades = [5, 15, 8, 3, 12, 20];
let precios = [899.99, 25.50, 45.00, 299.99, 199.99, 75.25];

function nuevoInventario() {
  let inventario = [];
  for (let i = 0; i < productos.length; i++) {
    inventario.push({nombre: productos[i], cantidad: cantidades[i], precio: precios[i]});
  }
  return inventario;
}

let inventario = nuevoInventario();
console.log(inventario);

function mostrarInventario() {
  console.log("=== INVENTARIO COMPLETO ===");
  for(let i = 0; i < inventario.length; i++){

    console.log(i + 1 + ". " + inventario[i].nombre + " - Cantidad: " + inventario[i].cantidad + " - Precio: €" + inventario[i].precio);
  }
}

mostrarInventario();
console.log();

function buscarProducto(nombreProducto) {
  console.log("=== BÚSQUEDA DE PRODUCTO ===");
  for(let i = 0; i < inventario.length; i++){
    nombreProducto = "laptop";
    if(inventario[i].nombre == nombreProducto){
        console.log("Buscando: " + nombreProducto);
        console.log("Producto encontrado en la posición " + i);
        console.log("Nombre: " + nombreProducto + " - Cantidad: " + inventario[i].cantidad + " - Precio: " + inventario[i].precio);
        break;
    }else{
        console.log("El producto NO existe");
    }

  }
}

buscarProducto("laptop");
console.log();

function analizarInventario() {
    console.log("=== ANÁLISIS DE INVENTARIO ===");

    let total = 0;
    let productoMasCaro = inventario[0];
    let productoMasBarato = inventario[0];
    let productoMenosUnidades = 0;
    let productoMasUnidades = inventario[0];

    for (let i = 0; i < inventario.length; i++) {
        total = total + (inventario[i].precio * inventario[i].cantidad);

        if (inventario[i].precio > productoMasCaro.precio) {
        productoMasCaro = inventario[i];
        }
        if (inventario[i].precio < productoMasBarato.precio) {
        productoMasBarato = inventario[i];
        }
        if (inventario[i].cantidad < 10) {
        productoMenosUnidades = productoMenosUnidades + 1;
        }
        if (inventario[i].cantidad > productoMasUnidades.cantidad) {
        productoMasUnidades = inventario[i];
        }
    }

    console.log("Valor total del inventario: €" + total);
    console.log("Producto más caro: " + productoMasCaro.nombre + " (€" + productoMasCaro.precio + ")");
    console.log("Producto más barato: " + productoMasBarato.nombre + " (€" + productoMasBarato.precio + ")");
    console.log("Productos con stock bajo: " + productoMenosUnidades);
    console.log("Producto con mayor stock: " + productoMasUnidades.nombre + " (" + productoMasUnidades.cantidad + " unidades)");
}

analizarInventario();
console.log();

function actualizarStock() {
    console.log("=== ACTUALIZACIÓN DE STOCK ===");
    let actualizado = 0;

    for (let i = 0; i < inventario.length; i++) {
        if (inventario[i].cantidad < 5) {
        console.log("Reabasteciendo " + inventario[i].nombre + ": " + inventario[i].cantidad + " → " + (inventario[i].cantidad + 10) + " unidades");
        inventario[i].cantidad = inventario[i].cantidad + 10;
        }
    }

    if (!actualizado) {
        console.log("Stock actualizado correctamente");
    } else {
        console.log("No se necesita reabastecimiento");
    }
}

actualizarStock();




