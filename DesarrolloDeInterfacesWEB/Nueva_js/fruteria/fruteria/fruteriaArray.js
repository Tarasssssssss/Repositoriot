const divForm=document.querySelector("#contenedor #formulario");
const divFrutas=document.querySelector("#contenedor #frutas");

let frutas=[["Plátano",2.3,20]];
let datos=[];

function crearFormulario(){
    divFrutas.innerHTML="";
    let form=document.createElement("div");
    form.id="form"
    let tipoFruta=document.createElement("input")
    tipoFruta.type = "text";
    tipoFruta.name = "tipoFruta";
    tipoFruta.id = "tipoFruta";
    form.append("Tipo de fruta: ",tipoFruta);
    let precioKilo=document.createElement("input")
    precioKilo.type = "number";
    precioKilo.name = "precioKilo";
    precioKilo.id = "precioKilo";
    form.append("Precio Kilo", precioKilo);
    let numeroKilos=document.createElement("input")
    numeroKilos.type = "number";
    numeroKilos.name = "numeroKilos";
    numeroKilos.id = "numeroKilos";
    form.append("Numero de kilos: ",numeroKilos);
    
    form.append(document.createElement("br"));
    let boton=document.createElement("button");
    boton.innerText="Enviar";
    boton.onclick=addFrutas;
    form.append(boton);

    divForm.append(form);
}


function mostrarFrutas(){
    divFrutas.innerHTML="";
    let ul=document.createElement("ul");

    for(let fruta of frutas){
        let li=document.createElement("li");
        li.innerHTML=`Tipo de fruta <strong>${fruta[0]}</strong> precio kilo <strong>${fruta[1]}</strong> numero de kilos <strong>${fruta[2]}</strong>`
        ul.append(li)
    }

    //Borramos el formulario
    divForm.innerHTML="";

    //Añadimos las frutas
    divFrutas.append(ul);
}

function mostrarComprarFrutas(){
    divFrutas.innerHTML="";
    let ul=document.createElement("ul");
    for(let indice in frutas){
        if(frutas[indice][2]>0)
        {
            let li=document.createElement("li");
            li.innerHTML=`Tipo de fruta <strong>${frutas[indice][0]}</strong> precio kilo <strong>${frutas[indice][1]}</strong> numero de kilos <strong>${frutas[indice][2]}</strong>`
            //Este div lo uso para buscar y crear el formulario
            li.innerHTML+=`<div id=divfruta${indice}></div>`
            let boton=document.createElement("button");
            boton.innerText="Comprar";
            boton.onclick=()=>{
                comprar(indice);
            }
            li.append(boton);
            ul.append(li);
        }
    }

    //Borramos el formulario
    divForm.innerHTML="";

    //Añadimos las frutas
    divFrutas.append(ul);
}


function addFrutas(){
    const tipo=document.getElementById("tipoFruta").value
    const precio=document.getElementById("precioKilo").value
    const kilos=document.getElementById("numeroKilos").value
    frutas.push([tipo,precio,kilos])
    mostrarFrutas();
}

function comprar(indice){
    const divfrutaid=document.getElementById("divfruta"+indice);

    let div=document.createElement("div");
    let cantidadFruta=document.createElement("input");
    cantidadFruta.type="number";
    cantidadFruta.name="cantidadFruta"+indice;
    cantidadFruta.id="cantidadFruta"+indice;
   
    let boton=document.createElement("button");
    boton.innerText="Comprar fruta";
    boton.onclick=()=>{
        compraFinal(indice);
    }
    div.append(cantidadFruta,boton);
    divfrutaid.append(div);
}

function compraFinal(indice){
    const cantidad=parseInt(document.getElementById("cantidadFruta"+indice).value);
    if(cantidad>frutas[indice][2]) {
        alert("Cantidad Demasiado grande");
    } else {
        let fruta=frutas[indice][0];
        let precioTotal=cantidad*frutas[indice][1]
        datos.push([fruta,cantidad,precioTotal]);
        //Restamos la cantidad
        frutas[indice][2]=frutas[indice][2]-cantidad;
        mostrarFrutas();
    }
    
}

function mostrarDatos(){
    divFrutas.innerHTML="";
    let ul=document.createElement("ul");
    let li=document.createElement("li");
    li.innerHTML=`Numero de tipos de fruta <strong>${frutas.length}</strong>`
    ul.append(li);
    let li1=document.createElement("li");
    let totalKilos=0;
    for(let fruta of frutas){
        totalKilos+=fruta[2];
    }

    li1.innerHTML=`Numero total de kilos de fruta <strong>${totalKilos}</strong>`
    ul.append(li1);
    
    let li2=document.createElement("li");
    let totalKilos2=0;
    for(let dato of datos){
        totalKilos2+=dato[1];
    }

    li2.innerHTML=`Numero total de kilos de fruta vendidos <strong>${totalKilos2}</strong>`
    ul.append(li2);
    
    let li3=document.createElement("li");
    let dinero=0;
    for(let dato of datos){
        dinero+=dato[2];
    }

    li3.innerHTML=`Numero total de dinero <strong>${dinero}</strong>`
    ul.append(li3);
    
    let li4=document.createElement("li");
    li4.innerHTML=`Media precio kilo <strong>${dinero/totalKilos2}</strong>`
    ul.append(li4);

    divFrutas.append(ul);

}