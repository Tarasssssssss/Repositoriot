setTimeout(crearPagina, 10000);

function crearPagina() {
  let contador = 0;
  const contadorNum = document.createElement("h3");
  contadorNum.id = "contador";
  contadorNum.textContent = contador;
  document.body.appendChild(contadorNum);
  const botones = [
    { texto: "Botón + 1", valor: 1 },
    { texto: "Botón + 1000", valor: 1000 },
    { texto: "Botón + 100000", valor: 100000 }
  ];
  const numClicks = {};
  botones.forEach(b => {
    const boton = document.createElement("button");
    boton.textContent = b.texto;
    document.body.appendChild(boton);
    boton.addEventListener("click", () => {
      const random = Math.floor(Math.random() * 10000);
      numClicks[b.texto] = (numClicks[b.texto] || 0) + 1;

      if (random % 2 === 0) {
        contador += b.valor;
      } else {
        contador -= b.valor;
      }
      contadorNum.textContent = contador;

      if (numClicks[b.texto] >= 3) {
        boton.disabled = true;
        alert(`${b.texto} El boton ha sido deshabilitado`);
      }
    });
  });
}