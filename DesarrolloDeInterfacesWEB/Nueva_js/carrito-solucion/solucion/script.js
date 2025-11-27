//El div donde hay que cambiar
const productosContainer = document.getElementById('productos');
let carrito = [];

//Contadores temporales de producto los uso para no comprar mas de 10 productos
let contadores=[];


/*
Añado en inventario la cantidad y el id
*/
function addAtributos() {
    for(let i=0;i<inventario.length;i++) {
        inventario[i]['id']=i;
        inventario[i]['cantProductos']=10;
    }
}

/*
La variable contadores la uso como temporal para saber como dejarlos
*/
function actualizarContadores() {
  for(let i=0;i<inventario.length;i++) {
    
    contadores[i]=inventario[i]['cantProductos'];  
  } 
}

/*
La primera vez tengo el objeto inventario con el id y la cantidad
y contadores 
[10,10,10,10....] 
*/
addAtributos();
actualizarContadores();

// Función para añadir un producto al carrito
function agregarAlCarrito(id) {
    let producto=inventario[id];
    producto['id']=id;
    carrito.push(producto);
    //El carrito añade un numero cada vez que tiene un elemento
    actualizarCarrito();
  }

// Función para actualizar la interfaz del carrito
function actualizarCarrito() {
    // Actualizar el contador del carrito
    const contador = document.getElementById('cart-count');
    contador.innerText = carrito.length;
  }


function mostrarProductos() {
    // Seleccionar el primer producto del inventario
    productosContainer.innerHTML="";
    let contenido = "";
    let id=0;
    for(let producto of inventario){
      // Usamos boostrap
      
      if(producto['cantProductos']==0) {
        contenido += '<div class="row sinStock">';
      } else {
        contenido += '<div class="row">';
      }
      contenido += '  <div class="col-md-4">';
      contenido += '    <img src="' + producto['url_imagen'] + '" alt="' + producto['descripcion'] + '" class="img-fluid">';
      contenido += '  </div>';
      contenido += '  <div class="col-md-8">';
      contenido += '    <h5>' + producto['descripcion'] + '</h5>';
      contenido += '    <p>Precio: $' + producto['precio'] + '</p>';
      contenido += '    <p>Descuento: ' + producto['descuento'] + '</p>';
      //En vez de mostrar el real utilizo el temporal
      contenido += '    <p>Stock: <span id="cart-count2"> ' + contadores[id] + '</span></p>';
      contenido += '    <button class="btn btn-primary" id='+id+'>Comprar</button>';
      contenido += '  </div>';
      contenido += '</div>';
      id++;
    }

    // Insertar el contenido generado al contenedor
    productosContainer.innerHTML = contenido;
    for(let i=0;i<inventario.length;i++){
      const boton=document.getElementById(i);
      if(inventario[i]['cantProductos']==0 || contadores[i]==0) {
        boton.disabled=true;
      } else {
        boton.addEventListener('click',()=>{
          //le paso la posicion del producto en array
          agregarAlCarrito(i);
          //Resto la variable temporal, pero no la original de esta forma es mas facil
          contadores[i]--;
          //De esta forma cada vez que hago añado un elemento se actualiza
          mostrarProductos();
        });
      }
    }
}

mostrarProductos();

//Boton carrito
const bCarrito=document.getElementById('cart-button');
bCarrito.addEventListener('click',comprar);

function restarStock(id){
    for(let producto of inventario) {
        if(producto['id']==id) {
            producto['cantProductos']--;
            //Cuando encuentro el elemento dejo de buscar
            break;
        }
    }
}


function comprar(){
  productosContainer.innerHTML="";
  let cadena="";
  let borrar=[];
  let total=0;
  for(let producto of carrito) {

    cadena += '<div class="row">';
    cadena += '  <div class="col-md-3">';
    cadena += '    <h5>' + producto['descripcion'] + '</h5>';
    cadena += '  </div>';
    cadena += '  <div class="col-md-3">';
    cadena += '    <p>Precio: sin iva $' + producto['precio'] + '</p>';
    cadena += '  </div>';
    cadena += '  <div class="col-md-3">';
    let precioIva=producto['precio']+producto['precio']*0.21;
    cadena += '    <p>Precio: con iva $' + precioIva + '</p>';
    cadena += '  </div>';
    let descuento=0;
    if(producto['descuento']=="black friday"){
      let productoDescuento=producto['precio']-producto['precio']*0.15;
      descuento=productoDescuento+productoDescuento*0.21;
    } else {
      let productoDescuento=producto['precio']-producto['precio']*0.07;
      descuento=productoDescuento+productoDescuento*0.21; 
    }
    cadena += '  <div class="col-md-3">';
    cadena += '    <p >Precio total iva y descuento$ <strong style="color:olive">' + descuento + '</strong></p>';
    cadena += '  </div>';

    cadena += '</div>';
    total+=descuento;
    borrar.push(producto['id']);
  }

  cadena += '  <div class="col-md-6">';
  cadena += '    <h3 >Total a pagar: $ <strong">' + total + '</strong></h3>';
  cadena += '  </div>';
  cadena+="<button id='pagar'>Pagar</button>"
  cadena+="<button id='nopagar'>No comprar</button>"
  productosContainer.innerHTML=cadena;
  document.getElementById('pagar').addEventListener('click',()=>{
    for(let producto of carrito) {
      //evitamos que aparezcan negativos
      if(producto['cantProductos']>0)
        restarStock(producto['id']);
    }
    
    carrito=[];
    actualizarCarrito();
    actualizarContadores();
    mostrarProductos();
  });
  /*
  Al tener una variable con contadores, el no comprar basta con poner los contadores como estaban en inventario.
  */
  document.getElementById('nopagar').addEventListener('click',()=>{
    carrito=[];
    actualizarCarrito();
    actualizarContadores();
    mostrarProductos();
  });
}