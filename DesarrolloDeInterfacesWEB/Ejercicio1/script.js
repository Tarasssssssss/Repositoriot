
const tamanios = { Pequeño: 2.50, Mediano: 3.00, Grande: 3.50 };
const tipos = { Solo: 0, Espresso: 0.50, Latte: 0.80, Macchiato: 1.00 };
const toppingsDisponibles = ['cacao', 'vainilla', 'caramelo', 'canela', 'nata', 'sirope chocolate', 'avellana'];
const preciosToppings = { '1-2': 0.5, '3-5': 1.0 };

let pedidos = [];
let inventario = [];

function mostrarCrearPedido() {
    let html = `<h2>Crear pedido</h2>
  <label>Tamaño:</label>
  <select id="tamano">`;
    for (let t in tamanios) {
        html += `<option value="${t}">${t}</option>`;
    }
    html += `</select><br><br>
  
  <label>Tipo de café:</label>
  <select id="tipo">`;
    for (let t in tipos) {
        html += `<option value="${t}">${t}</option>`;
    }
    html += `</select><br><br>
  
  <label>Toppings (máx 5, sin repetir):</label><br>`;
    for (let i = 0; i < toppingsDisponibles.length; i++) {
        html += `<input type="checkbox" name="topping" value="${toppingsDisponibles[i]}">${toppingsDisponibles[i]}<br>`;
    }

    html += `<br><button onclick="agregarPedido()">Añadir pedido</button>`;
    document.getElementById('contenido').innerHTML = html;
}

function agregarPedido() {
    const tamano = document.getElementById('tamano').value;
    const tipo = document.getElementById('tipo').value;

    let toppings = [];
    const checkboxes = document.getElementsByName('topping');
    for (let checkbox of checkboxes) {
        if (checkbox.checked) toppings.push(checkbox.value);
    }
    if (toppings.length > 5) {
        document.getElementById('contenido').innerHTML = '<p>Maximo 5 toppings a la ves</p>';
        return;
    }

    pedidos.push({ tamano, tipo, toppings });
    document.getElementById('contenido').innerHTML = '<p>Pedido añadido</p>';
}

function mostrarPedidos() {
    let html = '<h2>Pedidos activos</h2>';
    if (pedidos.length === 0) {
        html += '<p>No hay pedidos activos.</p>';
    } else {
        for (let i = 0; i < pedidos.length; i++) {
            let pedido = pedidos[i];
            html += `<div class="pedido">
        <b>Tamaño:</b> ${pedido.tamano}<br>
        <b>Tipo:</b> ${pedido.tipo}<br>
        <b>Toppings:</b> ${pedido.toppings.join(', ')}<br>
        <button onclick="finalizarPedido(${i})">Finalizar pedido</button>
      </div>`;
        }
    }
    document.getElementById('contenido').innerHTML = html;
}

function finalizarPedido(index) {
    const pedido = pedidos[index];
    let precio = tamanios[pedido.tamano] + tipos[pedido.tipo];
    const numToppings = pedido.toppings.length;
    if (numToppings >= 1 && numToppings <= 2) {
        precio += preciosToppings['1-2'];
    } else {
        numToppings >= 3 && numToppings <= 5
        precio += preciosToppings['3-5'];
    }

    inventario.push({ tamano: pedido.tamano, tipo: pedido.tipo, toppings: pedido.toppings, precioTotal: precio });
    let nuevosPedidos = [];
    for (let i = 0; i < pedidos.length; i++) {
        if (i !== index) nuevosPedidos.push(pedidos[i]);
    }
    pedidos = nuevosPedidos;

    document.getElementById('contenido').innerHTML = `<p>Pedido finalizado. Precio total: ${precio}€</p>`;
    mostrarPedidos();
}

function mostrarInventario() {
    let imprimirInfo = '<h2>Inventario (Pedidos finalizados)</h2>';
    if (inventario.length === 0) {
        imprimirInfo += '<p>No hay pedidos finalizados.</p>';
    } else {
        for (let info of inventario) {
            imprimirInfo += `<div class="inventario">
        <b>Tamaño:</b> ${info.tamano}<br>
        <b>Tipo:</b> ${info.tipo}<br>
        <b>Toppings:</b> ${info.toppings}<br>
        <b>Precio:</b> ${info.precioTotal}€<br>
      </div>`;
        }
    }
    document.getElementById('contenido').innerHTML = imprimirInfo;
}

function mostrarEstadisticasBeneficios() {
    if (inventario.length === 0) {
        document.getElementById('contenido').innerHTML = '<p>No hay pedidos finalizados.</p>';
        return;
    }

    let total = 0;
    for (let tipo of inventario) {
        total += tipo.precioTotal;
    }
    total = total;
    let contadorToppings = {};
    for (let i of inventario) {
        for (let tipo of i.toppings) {
            if (!contadorToppings[tipo]) contadorToppings[tipo] = 0;
            contadorToppings[tipo]++;
        }
    }

    let topingsTop = [];
    for (let t of toppingsDisponibles) {
        if (!contadorToppings[t]){
            continue;
        } 
        let count = contadorToppings[t];

        let inserted = false;
        for (let i = 0; i < topingsTop.length; i++) {
            if (count > topingsTop[i][1]) {
                topingsTop[t, count];
                inserted = true;
                break;
            }
        }
        if (!inserted && topingsTop.length < 3) {
            topingsTop.push([t, count]);
        }
        if (topingsTop.length > 3) {
            topingsTop.length = 3;
        }
    }

    let contadorTamanio = {};
    let contadorTipo = {};
    for (let info of inventario) {
        if (!contadorTamanio[info.tamano]) contadorTamanio[info.tamano] = 0;
        contadorTamanio[info.tamano]++;
        if (!contadorTipo[info.tipo]) contadorTipo[info.tipo] = 0;
        contadorTipo[info.tipo]++;
    }

    let tamanioMasVendido = '';
    let tamanioMaximo = 0;
    for (let tamanio of ['Pequeño', 'Mediano', 'Grande']) {
        if (contadorTamanio[tamanio] && contadorTamanio[tamanio] > tamanioMaximo) {
            tamanioMaximo = contadorTamanio[tamanio];
            tamanioMasVendido = tamanio;
        }
    }

    let tipoMasVendido = '';
    let tipoMaximo = 0;
    for (let tipo of ['Solo', 'Espresso', 'Latte', 'Macchiato']) {
        if (contadorTipo[tipo] && contadorTipo[tipo] > tipoMaximo) {
            tipoMaximo = contadorTipo[tipo];
            tipoMasVendido = tipo;
        }
    }

    let mediaDeTupings = {};
    for (let tamanio of ['Pequeño', 'Mediano', 'Grande']) {
        let suma = 0;
        let cantidad = 0;
        for (let info of inventario) {
            if (info.tamano === tamanio) {
                suma += info.toppings.length;
                cantidad++;
            }
        }
        mediaDeTupings[tamanio] = cantidad > 0 ? (suma / cantidad) : 0;
    }

    let estadisticas = `<h2>Estadisticas de beneficios</h2>
                <p>Dinero total: ${total}€</p>
                <p>3 toppings más usados: `;
    for (let i = 0; i < topingsTop.length; i++) {
        estadisticas += topingsTop[i][0];
        if (i < topingsTop.length - 1) estadisticas += ', ';
    }
    estadisticas += `</p>
    <p>Tamaño de cafe más vendido: ${tamanioMasVendido}</p>
    <p>Tipo de cafe más vendido: ${tipoMasVendido}</p>
    <p>Media toppings cafe Pequeño: ${mediaDeTupings['Pequeño']}</p>
    <p>Media toppings cafe Mediano: ${mediaDeTupings['Mediano']}</p>
    <p>Media toppings cafe Grande: ${mediaDeTupings['Grande']}</p>`;

    document.getElementById('contenido').innerHTML = estadisticas;
}