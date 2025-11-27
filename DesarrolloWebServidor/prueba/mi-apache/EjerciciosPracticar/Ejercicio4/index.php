<?php
    function formatear($a){
        echo "<pre>";
        print_r($a);
        echo "</pre>";
    }
    $numero = " ";
    $temperaturas = [];
    if(($_SERVER["REQUEST_METHOD"] === "POST") && isset($_POST["numero"])){
        $numero = $_POST["numero"] ?? "";
        for($i = 0; $i < $numero; $i++){
            $temperatura = rand(1, 30);
            $temperaturas[$i] = $temperatura;
        }
        sort($temperaturas);
        formatear($temperaturas);

        rsort($temperaturas);
        formatear($temperaturas);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="numero"></label>
        <input type="text" id="numero" name="numero">
    </form>
</body>
</html>

    


    