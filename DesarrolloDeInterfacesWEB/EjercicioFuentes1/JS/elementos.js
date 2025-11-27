const enlaces = document.querySelectorAll("article#aderecha a");

    for(let i = 0; i < enlaces.length; i++){
        enlaces[i].innerText = "Este es el enlace " + (i + 1);
    }
