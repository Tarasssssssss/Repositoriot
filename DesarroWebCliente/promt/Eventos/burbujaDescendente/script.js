let div=document.getElementById("div");
let boton=document.getElementById("boton");

document.body.addEventListener('click',()=>{
   
    alert("Has pulsado en el cuerpo");
    console.log("Has pulsado en el cuerpo");
},true);

div.addEventListener('click',()=>{
   
    alert("Has pulsado en el div");
    console.log("Has pulsado en el div");
},true);

boton.addEventListener('click',()=>{
    
    alert("Has pulsado en el boton");
    console.log("Has pulsado en el boton");
},true);