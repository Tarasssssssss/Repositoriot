const div1 = document.getElementById("div1");
const input = document.querySelectorAll("input[name='nombre']");

div1.addEventListener("click", () => {
    evento1();
})

function evento1(){
    alert("Has hecho click en el div");
}