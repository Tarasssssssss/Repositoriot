<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
       /* echo "Hola";
        $frutas = array("Hola", "Hola");
        foreach ($frutas as $key) {
            echo($key);
        }  */

        $cars = [
            ["Volvo",22,18],
            ["BMW",15,13],
            ["Saab",5,2],
            ["Land Rover",17,15]
        ];

       foreach($cars as $c ){
        echo "<br>";
        foreach($c as $f){
            echo $f , " ";
        }
       }
    ?>
</body>
</html>