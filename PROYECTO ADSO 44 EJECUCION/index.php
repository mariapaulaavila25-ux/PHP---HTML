<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba PHP</title>
</head>
<body>
    
    <h1>Integracion de PHP + HTML</h1>
    <a href="pagina2.php">Boton para ir a la página 2</a>
    <h2>Variables</h2>

    <?php
      $x=50;
      $pi=3.1416;
      $animal="perro";
      $saludo="Hola Compañeros";
      echo "x: $x, <br>π: $pi, <br>Animal: $animal, <br>Saludo: $saludo, <br>";
    ?>
    
    <h2>Operadores Aritméticos</h2>

    <?php
      $a=10;
      $b=5;
        echo "Suma: ", $a+$b, "<br>";
        echo "Resta: ", $a-$b, "<br>";
        echo "Multiplicación: ", $a*$b, "<br>";
        echo "División: ", $a/$b, "<br>";

        $a++;
        echo "Incremento: ", $a, "<br>";
        $b--;
        echo "Decremento: ", $b, "<br>";
    ?>

    <h2>Recogida de Datos en 2 pasos</h2>
    <h3>App introducir nombre</h3>
    <p>Introduce tu nombre:</p>
    <form action="saludo.php" method="post">
        <input type="text" name="nombre"> <br>
        <input type="submit" value="Aceptar">
    </form>
    
    <h3>App calcula la suma de dos numeros</h3>
    <form action="suma.php" method="post">
        Primer numero: <br> <input type="text" name="a"> <br>
        Segundo numero: <br> <input type="text" name="b"> <br>
        <input type="submit" value="Sumar">
    </form>

    <h2>Sentencia Condicional (if y switch)</h2>
    <h3>Sentecia If</h3>
        <?php
            $a =20;
            $b =10;
            if ($a>$b) {
            echo "a es mayor que b";
            } else {
            echo "b es mayor que a";
            }
        ?>
        <br>
        <?php
            $x = (20>6)?11:22;
            echo "El valor de x es: $x";
        ?>
    <h3>Operadores de Comparación</h3>
    <?php
        $a = 5;
        $b = "5";
        echo ($a==5)?"Verdadero":"Falso", "<br>";
        echo ($a===5)?"Verdadero":"Falso", "<br>";
        echo ($b==5)?"Verdadero":"Falso", "<br>";
        echo ($b===5)?"Verdadero":"Falso", "<br>";
    ?>
    <h3>Operadores Lógicos</h3>
    <?php
        $a = 8;
        $b = 7;
        $c = 3;
        echo ($a==$b) && ($c>$b), "<br>";
        echo ($a==$b) or ($b==$c), "<br>";
        echo !($b <=$c), "<br>";
    ?>

     <h3>Sentencia switch</h3>
    <?php
    $posicion = "arriba";
        switch ($posicion) {
            case "arriba": //bloque 1
                echo "la variable contiene ";
                echo "el valor de arriba";
                break;
            case "abajo": //bloque 2  
                echo "la variable contiene ";
                echo "el valor de abajo";
                break;
            default://bloque 3
                echo "la variable contiene otro valor ";
                echo "distinto al que mencionaste";
        }
    ?>
    <br>
    <a href="pagina2.php">Boton para ir a la página 2</a>
</body>
</html>