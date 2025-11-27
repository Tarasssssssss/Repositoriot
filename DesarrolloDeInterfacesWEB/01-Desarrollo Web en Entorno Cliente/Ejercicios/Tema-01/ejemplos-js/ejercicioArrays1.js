let array=[];
array.push(1,2,3,4,5);
array.pop();
console.log(array);
array.unshift(1,2);
console.log(array);
let a =array.pop();
console.log(a);
console.log(array);
let b=array.shift();
console.log(b);
console.log(array);
array.push(8);
console.log(array);
//push y pop para añadir o quitar por el final.
//unshift o shift para añadir o eliminar desde el principio.
//splice para modificar por el medio.
array.splice(4,1);
console.log(array);
array.splice(4,0,5,6,7,8,9);
console.log(array);
array.push("angel");
if(array.includes("angel")){
    array.splice(array.indexOf("angel"),1,"anas");
}
console.log(array);
console.log(array.indexOf("angel"));
console.log(array.includes("angel"));

