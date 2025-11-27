function anyadirNota() {
  const titulo = document.getElementById('tituloNota').value;
  const texto = document.getElementById('textoNota').value;
  const claseColor = document.getElementById('colorClase').value;
  const prioridad = document.getElementById('prioridad');
  const colorTexto = document.getElementById('colorTexto').value;

  const div = document.createElement('div');
  div.classList.add('caja', claseColor);
  div.style.color = colorTexto;
  div.innerHTML = `<h3>${titulo}</h3><p>${texto}</p>`;

  const contenedorConPrioridad = document.getElementById('contenedora');
  const contenedorSinPrioridad = document.getElementById('contenedorb');

  if(prioridad.checked) {
    contenedorConPrioridad.append(div); 
  } else {
    contenedorSinPrioridad.append(div); 
    div.classList.add('cajaGrande', claseColor);
  }

}