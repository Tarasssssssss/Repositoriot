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
let botonAnadir = false;
let botonBuscar = false;
let botonModificar = false;
let contNotasEliminadas=0;
let contNotasMod=0;


function anadir() {
   let formulario = document.getElementById("formulario");
   formulario.innerHTML = "";
   formulario.innerHTML += `
      <form id="formNotas">
         <label for="titulo">Título: </label>
         <input type="text" name="titulo" id="titulo"><br>
         <label for="texto">Texto: </label>
         <input type="text" name="texto" id="texto"><br>
         <label for="colorNota">Color Nota: </label>
         <select type="option" name="colorNota" id="colorNota">
            <option value="green">Verde</option>
            <option value="red">Rojo</option>
            <option value="blue">Azul</option>
            <option value="silver">Gris</option>
            <option value="gold">Oro</option>
            <option value="yellow">Amarillo</option>
         </select><br>
         <label for="colorTexto">Color Texto:</label>
         <input type="color" name="colorTexto" id="colorTexto"><br>
         <label>Prioridad:</label>
         <input type="radio" id="conPrioridad" name="prioridad" value="true">
         <label for="conPrioridad">Con prioridad</label>
         <input type="radio" id="sinPrioridad" name="prioridad" value="false" checked>
         <label for="sinPrioridad">Sin prioridad</label><br>
         <button type="button" onclick="anadirNota()">Añadir</button>
      </form>`
}

function anadirNota() {
   const titulo = document.getElementById("titulo").value;
   const texto = document.getElementById("texto").value;
   const colorNota = document.getElementById("colorNota").value;
   const colorTexto = document.getElementById("colorTexto").value;
   const prioridad = document.querySelector('input[name="prioridad"]:checked').value === "true";
   //Creo un div para la nueva nota
   const nuevaNota = document.createElement("div");
   const notaPrioridadSi = document.getElementById("caja-superior");
   const notaPrioridadNo = document.getElementById("caja-inferior");
   nuevaNota.innerHTML = `<h3>${titulo}</h3><p>${texto}</p>`;
   nuevaNota.style.backgroundColor = colorNota;
   nuevaNota.style.color = colorTexto;
   if (prioridad) {
      // asigno una clase al div
      nuevaNota.classList.add("nota-arriba")
      // añado nuevaNota a la caja-superior
      notaPrioridadSi.appendChild(nuevaNota);
   } else {
      nuevaNota.classList.add("nota-abajo");
      notaPrioridadNo.appendChild(nuevaNota);
   }
   document.getElementById("formNotas").reset();
}


/* Al darle al botón aparecerá un formulario que tendrá la siguientes opciones.
    Titulo
    Prioridad
    Color
    Buscar
Al darle a buscar te aparecerán todas las notas que cumplan la condición y desaparecerá el formulario.
Podrás modificar los datos de cada una de las notas o borrarla 
modificar: aparecerá un formulario que podrás cambiar prioridad, texto, titulo, color */


function buscar() {
   const formulario = document.getElementById("formulario");
   formulario.innerHTML = "";
   formulario.innerHTML += `
      <form id="formBuscar">
         <label for="titulo-bus">Título: </label>
         <input type="text" name="titulo-bus" id="titulo-bus"><br>
         <label for="colorNota-bus">Color Nota: </label>
         <select type="option" name="colorNota-bus" id="colorNota-bus">
            <option value="green">Verde</option>
            <option value="red">Rojo</option>
            <option value="blue">Azul</option>
            <option value="silver">Gris</option>
            <option value="gold">Oro</option>
            <option value="yellow">Amarillo</option>
         </select><br>
         <label>Prioridad:</label>
         <input type="radio" id="conPrioridad" name="prioridad" value="true">
         <label for="conPrioridad">Con prioridad</label>
         <input type="radio" id="sinPrioridad" name="prioridad" value="false" checked>
         <label for="sinPrioridad">Sin prioridad</label><br>
         <button type="button" onclick="buscarNota()">Buscar</button>
      </form>
      `
}

function buscarNota() {
   const tituloBus = document.getElementById("titulo-bus").value;
   const colorNotaBus = document.getElementById("colorNota-bus").value;
   const prioridadBus = document.querySelector('#formBuscar input[name="prioridad"]:checked').value === "true";
   const notas = document.querySelectorAll(".nota-arriba, .nota-abajo");
   let coincidencia = 0;

   for (let i = 0; i < notas.length; i++) {
      const nota = notas[i];
      const tituloNota = nota.querySelector("h3").textContent;
      const colorNota = nota.style.backgroundColor;
      const tienePrioridad = nota.classList.contains("nota-arriba");
      if (tituloBus === tituloNota && colorNotaBus === colorNota && prioridadBus === tienePrioridad) {
         nota.style.display = "block";
         coincidencia++;
         if (!nota.querySelector(".botones-nota")) {
            const botones = document.createElement("div");
            botones.classList.add("botones-nota");
            botones.innerHTML = `
               <button type="button" onclick="modificarNota(${i})">Modificar</button>
               <button type="button" onclick="eliminarNota(${i})">Eliminar</button>
               `;
            nota.appendChild(botones);
         }
      } else {
         notas[i].style.display = "none";
      }
   }

   if (coincidencia === 0) {
      alert("No se encontraron coincidencias");
      mostrarNotas();
   }
   document.getElementById("formulario").innerHTML = ""
}

function modificarNota(i) {
   let formularioMod = document.getElementById("formulario-modificar");
   if (!botonModificar) {
      formularioMod.innerHTML = `
      <form id="formMod">
         <label for="titulo-mod">Título: </label>
         <input type="text" name="titulo-mod" id="titulo-mod"><br>
         <label for="texto-mod">Texto: </label>
         <input type="text" name="texto-mod" id="texto-mod"><br>
         <label for="colorNota-mod">Color Nota: </label>
         <select type="option" name="colorNota-mod" id="colorNota-mod">
            <option value="green">Verde</option>
            <option value="red">Rojo</option>
            <option value="blue">Azul</option>
            <option value="silver">Gris</option>
            <option value="gold">Oro</option>
            <option value="yellow">Amarillo</option>
         </select><br>
         <label for="colorTexto-mod">Color Texto:</label>
         <input type="color" name="colorTexto-mod" id="colorTexto-mod"><br>
         <label>Prioridad:</label>
         <input type="radio" id="conPrioridad" name="prioridad" value="true">
         <label for="conPrioridad">Con prioridad</label>
         <input type="radio" id="sinPrioridad" name="prioridad" value="false" checked>
         <label for="sinPrioridad">Sin prioridad</label><br>
         <button type="button" onclick="modificar(${i})">Modificar</button>
      </form>
      `
      botonModificar = true;
   } else {
      formularioMod.innerHTML = "";
      botonModificar = false;
   }
}

function modificar(i) {
   const tituloMod = document.getElementById("titulo-mod").value;
   const textoMod = document.getElementById("texto-mod").value;
   const colorFondoMod = document.getElementById("colorNota-mod").value;
   const colorTextoMod = document.getElementById("colorTexto-mod").value;
   const prioridadMod = document.querySelector('input[name="prioridad"]:checked').value === "true";
   const notas = document.querySelectorAll(".nota-arriba, .nota-abajo");
   const nota = notas[i];
   const botones = document.querySelector(".botones-nota");

   nota.querySelector("h3").textContent = tituloMod;
   nota.querySelector("p").textContent = textoMod;
   nota.style.backgroundColor = colorFondoMod;
   nota.style.color = colorTextoMod;

   if (prioridadMod) {
      nota.classList.remove("nota-abajo");
      nota.classList.add("nota-arriba");
      document.querySelector("#caja-superior").appendChild(nota);
   } else {
      nota.classList.remove("nota-arriba");
      nota.classList.add("nota-abajo");
      document.querySelector("#caja-inferior").appendChild(nota);
   }
   if (botones) {
      botones.remove();
   }
   contNotasMod++;
   mostrarNotas();
   document.getElementById("formulario-modificar").innerHTML = "";
   botonModificar = false;
}

function eliminarNota(i) {
   const notas = document.querySelectorAll(".nota-arriba, .nota-abajo");
   notas[i].remove();
   contNotasEliminadas++;
   mostrarNotas();
}

function mostrarNotas() {

   const todas = document.querySelectorAll(".nota-arriba, .nota-abajo");
   for (let i = 0; i < todas.length; i++) {
      todas[i].style.display = "block";
      const botones = todas[i].querySelectorAll(".botones-nota");
      for (let j = 0; j < botones.length; j++) {
         botones[j].remove();
      }
   }
}

function estadisticas(){
   const formularioEstadistica= document.getElementById("formulario");
   const notas= document.querySelectorAll(".nota-arriba, .nota-abajo");
   const notasPri=document.querySelectorAll(".nota-arriba");
   const notasSin=document.querySelectorAll(".nota-abajo");
   let sumLetras= 0;
   let mediaLetras=0;
   for (let i = 0; i < notas.length; i++) {
      const texto=notas[i].querySelector("p").textContent.replaceAll(" ","");
      sumLetras+=texto.length;
   }
   if(notas.length>0){
      mediaLetras=(sumLetras/notas.length).toFixed(2);
   }
   
   formularioEstadistica.innerHTML="";
   formularioEstadistica.innerHTML+=`<h3>Estadísticas</h3><ul>`
   formularioEstadistica.innerHTML+=`
      <li>Número de notas activas: ${notas.length}</li>
      <li>Número de notas eliminadas: ${contNotasEliminadas}</li>
      <li>Número de notas modificadas: ${contNotasMod}</li>
      <li>Número de notas con prioridad: ${notasPri.length}</li>
      <li>Número de notas sin prioridad: ${notasSin.length}</li>
      <li>Número de letras de todas las notas activas: ${sumLetras}</li>
      <li>Media de letras, letras por notas: ${mediaLetras}</li>
      </ul>
      `

}


