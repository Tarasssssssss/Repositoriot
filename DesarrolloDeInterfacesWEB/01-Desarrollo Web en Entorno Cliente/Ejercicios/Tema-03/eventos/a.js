const div1 = document.getElementById("div1");
const input=document.querySelector("input[name='nombre']");

div1.addEventListener('click',()=>{
    evento1()
})

function evento1(){
    alert("Ha hecho click en div");
}