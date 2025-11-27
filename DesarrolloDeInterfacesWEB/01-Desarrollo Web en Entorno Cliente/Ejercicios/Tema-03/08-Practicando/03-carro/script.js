for (let i = 0; i < inventario.length; i++) {
  inventario[i].stock = 4;
  /* inventario[i].cesta = 0; */
}

const listaProductos = document.getElementById("productos");
const contadorCarro = document.getElementById("cart-count");

let carro = [];
let contador = 0;
let precioTotal = 0;
let mostrandoCarro = false;

function mostrarProductos() {

  listaProductos.innerHTML = "";
  mostrandoCarro = false;

  for (let i = 0; i < inventario.length; i++) {

    const producto = inventario[i];
    const div = document.createElement("div");

    let quitarBoton = "";
    let textoBoton = "Añadir Carro";
    if (producto.stock === 0) {
      quitarBoton = "disabled";
      textoBoton = "Sin stock";
    }
/*     <img src="${producto.url_imagen}" alt="${producto.descripcion}" width="150"><br></br>
 */    div.innerHTML = ` 
    <ul>
      <li>Nombre: ${producto.descripcion}</li>
      <li>Precio: ${producto.precio} $</li>
      <li>Descuento: ${producto.descuento}</li>
      <li>Stock: ${producto.stock}</li>    
    </ul>
    <button type="button" onclick="anadirCarro(${i})" ${quitarBoton}>${textoBoton}</button><br><br>
    `;
    listaProductos.appendChild(div);
  }
}

function anadirCarro(i) {

  const producto = inventario[i];

  if (producto.stock === 0) return;

  producto.stock--;
  contador++;
  contadorCarro.innerText = contador;

  let existe = false;

  for (let j = 0; j < carro.length; j++) {
    if (carro[j].descripcion === producto.descripcion) {
      carro[j].cantidad++;
      existe = true;
      break;
    }
  }

  if (!existe) {
    carro.push({
      descripcion: producto.descripcion,
      precio: producto.precio,
      cantidad: 1,
      ref: producto
    });
  }

  precioTotal += parseFloat(producto.precio);
  mostrarProductos();
}



const boton = document.getElementById("cart-button");
boton.addEventListener("click", mostrarCarro());

function mostrarCarro() {

  listaProductos.innerHTML = "";
  mostrandoCarro = true;

  for (let i = 0; i < carro.length; i++) {

    const productoCarro = carro[i];
    const div = document.createElement("div");
    div.innerHTML = `
    <ul>
      <li>Nombre: ${productoCarro.descripcion}</li>
      <li>Precio: ${productoCarro.precio} $</li>
      <li>Unidades: ${productoCarro.cantidad}</li>
      <li><button onclick="eliminar(${i})">Eliminar</button></li>
    </ul><br><br>
    `;
    listaProductos.appendChild(div);

  }
  listaProductos.innerHTML += `<h3>Precio total: ${precioTotal.toFixed(2)}</h3>`
  listaProductos.innerHTML += `
    <button onclick="vaciarCarro()">Vaciar Carro</button>
    <button onclick="comprar()">Comprar</button>
    <button onclick="mostrarProductos()">Volver</button>
    `
}

function eliminar(i) {
  const productoCarro = carro[i];
  const producto = productoCarro.ref;

  productoCarro.cantidad--;
  producto.stock++;
  contador--;
  contadorCarro.innerText = contador;

  precioTotal -= parseFloat(productoCarro.precio)

  if (productoCarro.cantidad === 0) {
    carro.splice(i, 1);
  }
  if (contador === 0) {
    alert("Se ha vaciado el carrito");
    mostrarProductos();
    return;
  }

  mostrarCarro();
}

function vaciarCarro() {

  for (let i = 0; i < carro.length; i++) {
    const productoCarro = carro[i];
    productoCarro.ref.stock += productoCarro.cantidad;
  }

  contador = 0;
  precioTotal = 0;
  carro = []
  contadorCarro.innerText = 0;
  mostrarProductos();
}

function comprar() {
  if (carro.length === 0) {
    alert("Vacio");
    mostrarProductos();
  } else {
    alert(`Su compra se ha realizado correctamente: ha gastado ${precioTotal} €.`);
    carro = []
    precioTotal = 0;
    contador = 0;
    contadorCarro.innerText = 0;
    mostrarProductos();
  }
}


mostrarProductos();


