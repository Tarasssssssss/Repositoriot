const contenedorr = document.getElementById("contenedorr");

crearFormulario();

function aniadirNota() {
    const form = document.getElementById("formNota");
    const buscar = document.getElementById("BuscarFormNota");
    const estadisticas = document.getElementById("estadisticasDiv");

    if (form.style.display === "none") {
        form.style.display = "block";
        buscar.style.display = "none";
        estadisticas.style.display = "none";
    } else {
        form.style.display = "none";
        buscar.style.display = "none";
        estadisticas.style.display = "none";
    }


}

function crearFormulario() {
    let form = document.createElement("form");
    form.id = "formNota";
    form.style.display = "none";

    let inputTitulo = document.createElement("input");
    inputTitulo.type = "text";
    inputTitulo.id = "tituloNota";
    inputTitulo.placeholder = "Título de la nota";
    inputTitulo.required = true;
    form.append(inputTitulo);
    form.append(document.createElement("br"));

    let inputTexto = document.createElement("textarea");
    inputTexto.id = "textoNota";
    inputTexto.placeholder = "Texto de la nota";
    inputTexto.required = true;
    form.append(inputTexto);
    form.append(document.createElement("br"));

    let opciones = document.createElement("select");
    opciones.id = "colorClase";
    let opcion1 = document.createElement("option");
    opcion1.value = "color1";
    opcion1.text = "Color1";
    let opcion2 = document.createElement("option");
    opcion2.value = "color2";
    opcion2.text = "Color2";
    let opcion3 = document.createElement("option");
    opcion3.value = "color3";
    opcion3.text = "Color3";
    let opcion4 = document.createElement("option");
    opcion4.value = "color4";
    opcion4.text = "Color4";
    let opcion5 = document.createElement("option");
    opcion5.value = "color5";
    opcion5.text = "Color5";
    let opcion6 = document.createElement("option");
    opcion6.value = "color6";
    opcion6.text = "Color6";
    opciones.append(opcion1);
    opciones.append(opcion2);
    opciones.append(opcion3);
    opciones.append(opcion4);
    opciones.append(opcion5);
    opciones.append(opcion6);
    form.append("Color de nota: ", opciones);
    form.append(document.createElement("br"));

    let inputColorTexto = document.createElement("input");
    inputColorTexto.type = "color";
    inputColorTexto.id = "colorTexto";
    form.append("Color de texto: ", inputColorTexto);
    form.append(document.createElement("br"));

    let prioridad = document.createElement("input");
    prioridad.type = "checkbox";
    prioridad.id = "prioridad";
    form.append("Nota con prioridad: ", prioridad);
    form.append(document.createElement("br"));


    let botonAñadir = document.createElement("button");
    botonAñadir.type = "button";
    botonAñadir.innerText = "Añadir";
    botonAñadir.onclick = anyadirNota;
    form.append(botonAñadir);

    contenedorr.append(form);
}

let notasAgregadas = [];

function anyadirNota() {
    const titulo = document.getElementById('tituloNota').value;
    const texto = document.getElementById('textoNota').value;
    const claseColor = document.getElementById('colorClase').value;
    const prioridad = document.getElementById('prioridad');
    const colorTexto = document.getElementById('colorTexto').value;

    let agregarNota = {
        titulo: titulo,
        texto: texto,
        fondo: claseColor,
        prioridad: prioridad.checked,
        colorTexto: colorTexto
    };

    notasAgregadas.push(agregarNota);

    const div = document.createElement('div');
    div.style.color = colorTexto;
    div.innerHTML = `<h3>${titulo}</h3>
                    <p>${texto}</p>
                    `;

    const contenedorConPrioridad = document.getElementById('contenedora');
    const contenedorSinPrioridad = document.getElementById('contenedorb');

    if (prioridad.checked) {
        div.classList.add('cajap', claseColor);
        contenedorConPrioridad.append(div);
    } else {
        div.classList.add('caja', claseColor);
        contenedorSinPrioridad.append(div);
    }

}

const buscar = document.getElementById("busqueda");

crearFormBusqueda();

function buscarNota() {
    const form = document.getElementById("formNota");
    const buscar = document.getElementById("BuscarFormNota");
    const estadisticas = document.getElementById("estadisticasDiv");

    if (buscar.style.display === "none") {
        buscar.style.display = "block";
        form.style.display = "none";
        estadisticas.style.display = "none";
    } else {
        buscar.style.display = "none";
        estadisticas.style.display = "none";
    }
}

function crearFormBusqueda() {
    let form = document.createElement("form");
    form.id = "BuscarFormNota";
    form.style.display = "none";

    let inputTitulo = document.createElement("input");
    inputTitulo.type = "text";
    inputTitulo.id = "buscarTituloNota";
    inputTitulo.placeholder = "Buscar el título de la nota";
    inputTitulo.required = true;
    form.append(inputTitulo);
    form.append(document.createElement("br"));

    let prioridad = document.createElement("input");
    prioridad.type = "checkbox";
    prioridad.id = "buscarPrioridad";
    form.append("Buscar nota con prioridad: ", prioridad);
    form.append(document.createElement("br"));

    let opciones = document.createElement("select");
    opciones.id = "buscarColorClase";
    let opcion1 = document.createElement("option");
    opcion1.value = "color1";
    opcion1.text = "Color1";
    let opcion2 = document.createElement("option");
    opcion2.value = "color2";
    opcion2.text = "Color2";
    let opcion3 = document.createElement("option");
    opcion3.value = "color3";
    opcion3.text = "Color3";
    let opcion4 = document.createElement("option");
    opcion4.value = "color4";
    opcion4.text = "Color4";
    let opcion5 = document.createElement("option");
    opcion5.value = "color5";
    opcion5.text = "Color5";
    let opcion6 = document.createElement("option");
    opcion6.value = "color6";
    opcion6.text = "Color6";
    opciones.append(opcion1);
    opciones.append(opcion2);
    opciones.append(opcion3);
    opciones.append(opcion4);
    opciones.append(opcion5);
    opciones.append(opcion6);
    form.append("Buscar color de nota: ", opciones);
    form.append(document.createElement("br"));

    let botonAñadir = document.createElement("button");
    botonAñadir.type = "button";
    botonAñadir.innerText = "Buscar nota";
    botonAñadir.onclick = busquedaNota;
    form.append(botonAñadir);

    buscar.append(form);
}

function busquedaNota() {
    const buscarTitulo = document.getElementById('buscarTituloNota').value;
    const buscarPrioridad = document.getElementById('buscarPrioridad').checked;
    const buscarColorClase = document.getElementById('buscarColorClase').value;

    const contenedorbuscar = document.getElementById('busqueda');

    for (const nota of notasAgregadas) {
        if (nota.titulo == buscarTitulo & nota.prioridad == buscarPrioridad & nota.fondo == buscarColorClase) {
            const contenedorConPrioridad = document.getElementById('busqueda');
            const contenedorSinPrioridad = document.getElementById('busqueda');
            const div = document.createElement("div");
            div.classList.add('caja', nota.fondo);
            div.style.color = nota.colorTexto;
            div.innerHTML = `<h3>${buscarTitulo}</h3>
                            <p>${nota.fondo}</p>
                            <p>Prioridad: ${nota.prioridad ? "Sí" : "No"}</p>
                            `;

            if (buscarPrioridad) {
                div.classList.add('cajap', nota.fondo);
                contenedorConPrioridad.append(div);
            } else {
                div.classList.add('cajag', buscarColorClase)
                contenedorSinPrioridad.append(div);

            }

            contenedorbuscar.append(div);
        }
    }
}

function estadisticas() {
    let totalNotas = 0;
    let notasConPrioridad = 0;
    let notasSinPrioridad = 0;
    let totalLetras = 0;

    for (const nota of notasAgregadas) {
        totalNotas++;
        totalLetras += nota.texto.length;

        if (nota.prioridad) {
            notasConPrioridad++;
        } else {
            notasSinPrioridad++;
        }
    }

    let mediaLetras = 0;
    if (totalNotas > 0) {
        mediaLetras = totalLetras / totalNotas;
    }

    const estadisticas = document.getElementById("estadisticasDiv");

    estadisticas.innerHTML = `
        <h2>Número de notas activas: ${totalNotas}</h2><br>
        <h2>Notas con prioridad: ${notasConPrioridad}</h2><br>
        <h2>Notas sin prioridad: ${notasSinPrioridad}</h2><br>
        <h2>Número total de letras: ${totalLetras}</h2><br>
        <h2>Media de letras por nota: ${mediaLetras}</h2>
    `;
    const form = document.getElementById("formNota");
    const buscar = document.getElementById("BuscarFormNota");

    if (estadisticas.style.display === "none") {
        estadisticas.style.display = "block";
        form.style.display = "none";
        buscar.style.display = "none";
    } else {
        form.style.display = "none";
        buscar.style.display = "none";
        estadisticas.style.display = "none";
    }
}







