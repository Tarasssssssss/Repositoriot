// Crear un programa que calcule el descuento en una compra según la edad del cliente.
//Pide al usuario su edad usando prompt()
//Pide el precio del producto que va a comprar
//Aplica los siguientes descuentos:Menores de 18 años: 15% de descuento
//Entre 18 y 65 años: Sin descuento
//Mayores de 65 años: 20% de descuento
//Muestra el precio original, el descuento aplicado y el precio final usando alert()

let edad = parseInt(prompt("Introduzca su edad"));
let precio = parseInt(prompt("Cual es el precio del producto"));
let descuento;
let precioFinal;
if(edad < 18){
    descuento=precio*0.15;
    precioFinal=precio-descuento;
    alert("Precio original: "+precio+ " Descuento aplicado: "+descuento+ " Precio final: "+precioFinal);
}else if (edad <= 65){
    descuento=0;
    precioFinal=precio-descuento;
    alert("Precio original: "+precio+ " Descuento aplicado: "+descuento+ " Precio final: "+precioFinal);
}else{
    descuento=precio*0.2;
    precioFinal=precio-descuento;
    alert("Precio original: "+precio+ " Descuento aplicado: "+descuento+ " Precio final: "+precioFinal);
}