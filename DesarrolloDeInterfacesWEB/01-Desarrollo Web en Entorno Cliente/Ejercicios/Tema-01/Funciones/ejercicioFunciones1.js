const prompt = require('prompt-sync')();

let productos = ['laptop', 'mouse', 'teclado', 'monitor', 'tablet', 'auriculares'];
let cantidades = [5, 15, 8, 3, 12, 20];
let precios = [899.99, 25.50, 45.00, 299.99, 199.99, 75.25];

// 1- UNIFICAR PRODUCTOS
// Crea una función nuevoInventario() que convine los 3 arrays en un solo inventario para que no haya problemas con los indices. La relación de productos es

const inventario=[];

function nuevoInventario(productos,cantidades,precios){
    
    for(let i=0;i<productos.length;i++){
        inventario.push({producto:productos[i],cantidad:cantidades[i],precio:precios[i]});
    }
}

nuevoInventario(productos,cantidades,precios);
console.log(inventario);

// 2 - MOSTRAR INVENTARIO COMPLETO
// Crea una función mostrarInventario() que muestre todos los productos del inventario con el siguiente formato:

function mostrarInventario(inventario){
    console.log("=== INVENTARIO COMPLETO===");
    let i=1;
    for(let p in inventario){
        console.log(`${i}. ${inventario[p].producto} - Cantidad: ${inventario[p].cantidad} - Precio: ${inventario[p].precio}`);
        i++;
    }
}

mostrarInventario(inventario);


// 3 - BÚSQUEDA DE PRODUCTOS
// Crea una función buscarProducto(nombreProducto) que:
// Busque un producto en el nuevo inventario
// Si lo encuentra, muestre su información completa.
// Si no lo encuentra, muestre un mensaje indicando que no existe

let nombreProducto=prompt("Introduce el nombre del producto que desea buscar: ");

function buscarProducto(nombreProducto){
  
    let productoEncontrado = false;
    console.log("Buscando: "+nombreProducto);

    for(let i = 0; i<inventario.length;i++){
        if(inventario[i].producto===nombreProducto){
            console.log("Producto encontrada en la posición: "+[i+1]);
            console.log(inventario[i]);
            productoEncontrado=true;
            break;
        }
    }
    if(!productoEncontrado){
        console.log("El producto no existe.");
    }
}

buscarProducto(nombreProducto);

// ANÁLISIS DE INVENTARIO
// Crea una función analizarInventario() que calcule y muestre:
// El valor total del inventario (suma de precio × cantidad de cada producto)
// El producto más caro y el más barato
// Cuántos productos tienen stock bajo (menos de 10 unidades)
// El producto con mayor stock

function analizarInventario(){
    let valorInventario = 0;
    let productoMaxValor = inventario[0];
    let productoMinValor = inventario[0];
    let cont = 0;
    let stockMax = inventario[0];
    for(let i=0; i<inventario.length;i++){
        valorInventario+=(inventario[i].precio*inventario[i].cantidad);
        if(inventario[i].precio>productoMaxValor.precio){
            productoMaxValor=inventario[i];
        }
        if(inventario[i].precio<productoMinValor.precio){
            productoMinValor=inventario[i];
        }
        if(inventario[i].cantidad<10){
            cont++;
        }
        if(inventario[i].cantidad>stockMax.cantidad){
            stockMax=inventario[i];
        }
    }

    console.log("Valor total del inventario :" + valorInventario);
    console.log("Producto más caro: " + productoMaxValor.producto + ` (${productoMaxValor.precio})`);
    console.log("Producto más barato: " + productoMinValor.producto + ` (${productoMinValor.precio})`);
    console.log("Productos con menos de 10 unidades: " + cont);
    console.log("Producto con más unidades: "+ `${stockMax.producto} (${stockMax.cantidad})`);
}

analizarInventario(inventario);


// GESTIÓN DE STOCK
// Crea una función actualizarStock() que:
// Recorra todos los productos
// Para aquellos con stock menor a 5 unidades, añada 10 unidades más
// Muestre qué productos han sido reabastecidos
// Muestre el inventario actualizado

function actualizarStock(){
    let reabastecimientoOk = false;
for(let i=0; i<inventario.length;i++){
    if(inventario[i].cantidad<5){
        reabastecimientoOk=true;
        inventario[i].cantidad+=10;
        console.log(`Reabasteciendo ${inventario[i].producto}: ${inventario[i].cantidad-10} → ${inventario[i].cantidad} unidades`);
    }
}
if(!reabastecimientoOk){
    console.log("Todos los productos tienen más de 5 unidades.")
} else{
    console.log("Stock actualizado correctamente");
}

}


actualizarStock(inventario);