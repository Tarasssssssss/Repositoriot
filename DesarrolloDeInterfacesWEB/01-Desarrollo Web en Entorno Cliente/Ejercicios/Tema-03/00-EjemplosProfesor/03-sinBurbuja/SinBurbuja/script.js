
let div=document.getElementById("div");
let boton=document.getElementById("boton");

document.body.addEventListener('click',()=>{
    alert("Has pulsado en el cuerpo");
    console.log("Has pulsado en el cuerpo");
},true);

div.addEventListener('click',(event)=>{
    event.stopPropagation();
    alert("Has pulsado en el div");
    console.log("Has pulsado en el div");
});

boton.addEventListener('click',(event)=>{
    event.stopPropagation();
    alert("Has pulsado en el boton");
    console.log("Has pulsado en el boton");
})