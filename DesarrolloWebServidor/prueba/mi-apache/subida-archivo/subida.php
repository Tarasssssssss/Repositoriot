<?php
$directorio = "directorio/";// directorio donde se almacenera el archivo
if($_SERVER["REQUEST_METHOD"]==="POST"){
    if(isset($_FILES["archivo"])){
        $archivo = $_FILES["archivo"];
        $nombreArchivo = $archivo["name"];
        $sizeArchivo = $archivo["size"];
        $tipoArchivo = $archivo["type"];
        $temporalArchivo = $archivo["tmp_name"];
        $errorArchivo = $archivo["error"];
        $ancho = $_POST["ancho"];

        if($errorArchivo === 0){
            $tipos_permitidos = ["image/png", "image/jpg", "image/jpeg", "image/gif"];

            if(!in_array($tipoArchivo, $tipos_permitidos)){
                echo "No es un archivo permitido";
                exit;
            }
            $tamanyo_max = 2 * 1024 * 1024; // en bytes, 2 MB
            if($sizeArchivo > $tamanyo_max){
                echo "El archivo es demasiado grande";
                exit;
            }

            if(!file_exists($directorio)){
                mkdir($directorio, 0777, true);
            }
            $nombre = uniqid(). "_". $nombreArchivo;
            if (move_uploaded_file($temporalArchivo, $directorio . $nombre)){
                echo "El archivo $nombre se ha subido correctamente";
                $nombreCompleto = $directorio . $nombre;
                echo "<img width='$ancho' src='$nombreCompleto' alt='Imagen'>";
            }else{
                echo "Hubo un error en la subida del archivo ";
                exit;
            }

        }else{
            echo "No se ha enviado archivo: " . $errorArchivo;
        }
    }
}else{
    echo "No se ha enviado formulario";
}