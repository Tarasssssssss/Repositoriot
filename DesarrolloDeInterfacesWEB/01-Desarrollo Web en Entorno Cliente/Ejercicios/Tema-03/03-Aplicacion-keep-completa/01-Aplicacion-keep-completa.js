
let botonAnadir = false;

function anadir() {
   let formularioNota = document.getElementById("form-nota");
   if (!botonAnadir) {
      formularioNota.innerHTML = `
   <form>
        <label for="titulo">Título nota: </label>
        <input type="text" name="titulo" id="titulo"><br>
        <label for="texto">Texto: </label>
        <input type="text" name="texto" id="texto"><br>
        <label for="colorFondo">Color del fondo: </label>
        <select name="colorFondo" id="colorFondo">
            <option value="red">Rojo</option>
            <option value="green">Verde</option>
            <option value="darkblue">Azul Oscuro</option>
            <option value="purple">Morado</option>
            <option value="orange">Naranja</option>
            <option value="black">Negro</option>
        </select><br>
        <label for="colorTexto">Color Texto: </label>
        <input type="color" name="colorTexto" id="colorTexto"><br>
        <label for="prioridad">Nota con prioridad: </label>
        <input type="checkbox" name="prioridad" id="prioridad"><br>
        <button type="button" onclick="crearNota()">Añadir Nota</button>
    </form>
    `
      botonAnadir = true;
   } else {
      formularioNota.innerHTML = "";
      botonAnadir = false;
   }

}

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
   nuevaNota.dataset.colorFondo = colorFondo;
   nuevaNota.dataset.prioridad = prioridad;

   if (prioridad) {
      nuevaNota.classList.add("nota-arriba");
      notaConPrioridad.appendChild(nuevaNota);
   } else {
      nuevaNota.classList.add("nota-abajo");
      notaSinPrioridad.appendChild(nuevaNota);
   }
   anadir();
}

function buscar() {
   let formularioBuscar = document.getElementById("form-buscarNota");
   formularioBuscar.innerHTML = `
   <form>
        <label for="titulo">Título: </label>
        <input type="text" id="titulo" name="titulo"><br>
        <label for="prioridad">Prioridad: </label>
        <input type="checkbox" id="prioridad" name="prioridad"><br>
        <label for="colorFondo">Color de la nota: </label>
        <select name="colorFondo" id="colorFondo">
            <option value="red">Rojo</option>
            <option value="green">Verde</option>
            <option value="darkblue">Azul Oscuro</option>
            <option value="purple">Morado</option>
            <option value="orange">Naranja</option>
            <option value="black">Negro</option>
        </select><br>
        <button type="button" onclick="buscarNota()">Buscar Nota</button>
    </form>
   `
}

function buscarNota() {
   const titulo = document.getElementById("titulo").value;
   const prioridadCheck = document.getElementById("prioridad").checked;
   const colorFondo = document.getElementById("colorFondo").value;
   const notas = document.querySelectorAll(".nota-arriba, .nota-abajo");

   for (let i = 0; i < notas.length; i++) {
      const tituloNota = notas[i].querySelector("h3").textContent.toLowerCase();
      const prioridadNota = notas[i].dataset.prioridad === "true";
      const colorNota = notas[i].dataset.colorFondo;
      if (tituloNota.includes(titulo) && colorFondo === colorNota && prioridadCheck === prioridadNota) {
         notas[i].style.display = "block";
         if (!notas[i].querySelector("#botones-nota")) {
            const botones = document.createElement("div");
            botones.id = "botones-nota";
            botones.innerHTML = `
            <button onclick="modificarNota(${i})">Modificar</button>
            <div id="mod-${i}"></div>
            <button onclick="eliminarNota(${i})">Eliminar</button>
            `
            notas[i].appendChild(botones);
         }


      } else {
         notas[i].style.display = "none";
      }
   }
   document.getElementById("form-buscarNota").innerHTML = "";
}


function modificarNota(i) {
   let notas = document.querySelectorAll(".nota-arriba, .nota-abajo"); // OPCIONAL - Para ver el valor original
   let nota = notas[i]; // OPCIONAL - Para ver el valor original

   let divModificar = document.getElementById("modificar-formulario");
   // OPCIONAL - Con el value consigo enseñar al usuario valor original.
   divModificar.innerHTML = `
   <form>
        <label for="titulo-mod">Título: </label>
        <input type="text" id="titulo-mod" value="${nota.querySelector("h3").textContent}"><br>
        <label for="texto-mod">Texto: </label>
        <input type="text" id="texto-mod" value="${nota.querySelector("p").textContent}"><br>
        <label for="prioridad-mod">Prioridad: </label>
        <input type="checkbox" id="prioridad-mod" ${nota.dataset.prioridad === "true" ? "checked" : ""}><br>
        <label for="colorFondo-mod">Color de la nota: </label>
        <select id="colorFondo-mod">
            <option value="red" ${nota.dataset.colorFondo==="red"?"selected":""}>Rojo</option>
            <option value="green" ${nota.dataset.colorFondo==="green"?"selected":""}>Verde</option>
            <option value="darkblue" ${nota.dataset.colorFondo==="darkblue"?"selected":""}>Azul Oscuro</option>
            <option value="purple" ${nota.dataset.colorFondo==="purple"?"selected":""}>Morado</option>
            <option value="orange" ${nota.dataset.colorFondo==="orange"?"selected":""}>Naranja</option>
            <option value="black" ${nota.dataset.colorFondo==="black"?"selected":""}>Negro</option>
        </select><br>
        <button type="button" onclick="modificar(${i})">Actualizar datos</button>
    </form>
   `
}

function modificar(i) {
   const notas = document.querySelectorAll(".nota-arriba, .nota-abajo");
   const nota = notas[i];
   const titulo = document.getElementById("titulo-mod").value;
   const texto = document.getElementById("texto-mod").value;
   const prioridad = document.getElementById("prioridad-mod").checked;
   const colorFondo = document.getElementById("colorFondo-mod").value;

   nota.querySelector("h3").textContent = titulo;
   nota.querySelector("p").textContent = texto;
   nota.style.backgroundColor = colorFondo;
   nota.dataset.colorFondo = colorFondo;
   nota.dataset.prioridad = prioridad;

   if (prioridad && nota.classList.contains("nota-abajo")) {
      nota.classList.remove("nota-abajo");
      nota.classList.add("nota-arriba");
      document.querySelector(".caja-superior").appendChild(nota);
   } else if (!prioridad && nota.classList.contains("nota-arriba")) {
      nota.classList.remove("nota-arriba");
      nota.classList.add("nota-abajo");
      document.querySelector(".caja-inferior").appendChild(nota);
   }

   document.getElementById(`mod-${i}`).innerHTML = "";
   mostrarTodas()
}

function eliminarNota(i) {
   const notas = document.querySelectorAll(".nota-arriba, .nota-abajo");
   notas[i].remove();
   mostrarTodas()
}

function mostrarTodas() {
   const notas = document.querySelectorAll(".nota-arriba, .nota-abajo");
   for (let i = 0; i < notas.length; i++) {
      notas[i].style.display = "block";
   }
}


/* Botón buscar nota

Al darle al botón aparecerá un formulario que tendrá la siguientes opciones.

    Titulo
    Prioridad
    Color
    Buscar

Al darle a buscar te aparecerán todas las notas que cumplan la condición y desaparecerá el formulario.
Podrás modificar los datos de cada una de las notas o borrarla 
modificar: aparecerá un formulario que podrás cambiar prioridad, texto, titulo, color */
