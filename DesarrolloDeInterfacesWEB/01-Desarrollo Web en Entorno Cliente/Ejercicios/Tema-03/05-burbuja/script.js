const divGrande=document.getElementById("grande");
const divMediano=document.getElementById("mediano");
const divPequeno=document.getElementById("pequeno");

divGrande.addEventListener('click',()=>{
    alert("Click grande");
})

divMediano.addEventListener('click',()=>{
    alert("Click mediano");
})

divPequeno.addEventListener('click',()=>{
    alert("Click pequeno");
},false)