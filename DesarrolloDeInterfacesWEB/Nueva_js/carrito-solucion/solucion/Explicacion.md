# Explicación del ejercicio del carrito
Este ejercicio es un muy comun por un lado tenemos un objeto en inventario. En este caso es un fichero, pero puede venir de una conexión externa como api rest.

## 1. Modificar inventario
Lo modificamos y le añadimos dos atributos

````javascript
function addAtributos() {
    for(let i=0;i<inventario.length;i++) {
        inventario[i]['id']=i;
        inventario[i]['cantProductos']=10;
    }
}
````

> Añado la cantida con `inventario[i]['cantProductos']=10;`
> 
> > Le damos una cantidad inicial de 10


> Le añadado el id `inventario[i]['id']=i`
>
> > Esto lo hago por comodidad luego trabajo con bucle **`for..of`** en vez de trabajar con el indice

## 2. Variables contadores
Tengo un variable contador

````javascript
let contadores=[];
````

Es una variable temporal que la uso para el estado y poder volver a el 

> Hago 3 clicks en un producto es decir compro tres productos.
>
> > Lo que muesto en la paguina es el contador decrementado.
>
> > Esto lo hago por que si deshago la compra actualizo contador con `inventario[i]['cantProductos']` restauro el estado

## 3. Carrito
En el carrito guardo el objeto para ello uso el id es decir el indice.

Hago un push de un elemento del inventario y lo añado a carrito.

De esa forma tengo los datos necesarios para mostrarlo

Actualizar carrito solo muestra el tamaño del carrito

````javascript
function actualizarCarrito() {
    // Actualizar el contador del carrito
    const contador = document.getElementById('cart-count');
    contador.innerText = carrito.length;
  }

````

### No pagar

> Vaciamos el carrito.
> 
> > Al quitar los productos el tamaño es 0 que es lo que se muestra

````javascript
document.getElementById('nopagar').addEventListener('click',()=>{
   carrito=[];
   actualizarCarrito();
   actualizarContadores();
   mostrarProductos();
 });
````

> `actualizarCarrito()`
> 
> > Modifica el valor del span a 0

> `actualizarContadores()`
> 
> > Tengo los valores originales en inventario y lo actulizo la variable tempora
>
> Muestro el invenatio


### Comprar
Restamos lo valores de los contadores a inventario

````javascript
document.getElementById('pagar').addEventListener('click',()=>{
    for(let producto of carrito) {
      //evitamos que aparezcan negativos
      if(producto['cantProductos']>0)
        restarStock(producto['id']);
    }
````

> RestarStock usa la variable contadores para actualizar inventario