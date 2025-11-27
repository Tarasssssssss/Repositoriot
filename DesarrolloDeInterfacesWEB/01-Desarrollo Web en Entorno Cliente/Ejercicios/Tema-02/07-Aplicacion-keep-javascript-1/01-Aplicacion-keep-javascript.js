/* 
Crear notas de forma dinamica.
Debajo del titulo debe aparecer un formulario para crear notas. Va a tener las siguientes opciones.

    Titulo de la nota
    Texto de la nota
    Clase de color de la nota, debe aparecer un select con las 6 clases de color y debe permitir escoger una
    Con prioridad sin prioridad: las notas con prioridad deben aparecer arriba, la notas sin prioridad abajo
    Color del texto, debe permtir escoger el color en la nota.

Cada vez que insertemos una nota nueva, debe mostrar todas la notas como se han añadido. Es decir debenemos tener un contenedor de notas y esas se debe mostrar. Cuando se añade una nueva se muestra todas mas la añadida con la propiedades que hemos puesto en el formulario.
 */



function crearNota() {
   const tituloNota = document.getElementById("titulo").value;
   const textoNota = document.getElementById("texto").value;
   const colorFondo = document.getElementById("colorFondo").value;
   const colorTexto = document.getElementById("colorTexto").value;
   const prioridad = document.getElementById("prioridad").checked;
   const nuevaNota = document.createElement("div");
   const notaConPrioridad = document.querySelector(".caja-superior");
   const notaSinPrioridad = document.querySelector(".caja-inferior");
   nuevaNota.innerHTML = `<h3>${tituloNota}</h3><p>${textoNota}</p>`
   nuevaNota.style.backgroundColor = colorFondo;
   nuevaNota.style.color = colorTexto;
   
   if (prioridad) {
      nuevaNota.classList.add("nota-arriba");
      notaConPrioridad.appendChild(nuevaNota);
   } else {
      nuevaNota.classList.add("nota-abajo");
      notaSinPrioridad.appendChild(nuevaNota);
   }
}
