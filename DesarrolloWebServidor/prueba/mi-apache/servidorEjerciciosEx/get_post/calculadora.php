<?php

 $resultado = 0;
 if ($_SERVER["REQUEST_METHOD"] === "POST") {
         $op1 = $_POST["op1"];
     $op2 = $_POST["op2"];
     $operacion = $_POST["operacion"];
     if (isset($op1) && isset($op2)) {
         switch ($operacion) {
             case '+':
                 $resultado = "$op1 + $op2 = ".$op1+$op2;
                 break;
             case '-':
                 $resultado = "$op1 - $op2 = ".$op1-$op2;
                break;
           case '*':
               $resultado = "$op1 * $op2 = ".$op1*$op2;
               break;
             case '/':
                 $resultado = "$op1 / $op2 = ".$op1/$op2;
                 break;
         }
     }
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

    <form action="" method="POST">
        <h1>CALCULADORA</h1>
        <label for="">Operando 1: </label>
        <input type="number" name="op1">
        <br>
        <label for="">Operando 2: </label>
        <input type="number" name="op2">
        <br>
        <label for="">Operacion: </label>
        <select name="operacion" id="">
            <option value="+">SUMA (+)</option>
            <option value="-">RESTA (-)</option>
            <option value="*">MULTIPLICACION (*)</option>
            <option value="/">DIVISION (/)</option>
        </select>
        <br>
        <input type="submit" value="calcular">
    </form>
    <hr>
    <?php if (!empty($resultado)) :  ?>
        <p style="font-weight: bold; font-size: 1em;"> <?php echo $resultado ?> </p>
    <?php endif; ?> 
</body>

</html>