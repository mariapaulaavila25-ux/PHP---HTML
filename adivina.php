<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adivina El Numero</title>
</head>
<body>
    <?php
        $numerointroducido = $_POST['numerointroducido'];
        $oportunidades = $_POST['oportunidades'];

        $numerosecreto = 32;

        if ($numerointroducido == $numerosecreto) {
            echo "Felicidades, adivinaste el numero secreto";
        } else {
            $oportunidades--;
            if ($oportunidades==0) {
                echo "Lo siento, no adivinaste el numero secreto";
            } else {
                if ($numerointroducido!=555){
                    if ($numerosecreto > $numerointroducido) {
                        echo "El numero que estoy adivinando es mayor que el numero";
                        echo " que estas introduciendo.<br>";
                } else {
                        echo "El numero que estoy adivinando es menor que el numero";
                        echo " que estas introduciendo.<br>";
                    }
                }
                    ?>
                    <P>Te quedan <?php echo $oportunidades; ?> oportunidades para adivinar el numero secreto</P>
                    <p>Introduce un numero del 0 al 100</p>

                    <form action="adivina.php" method="post">
                        <input type="text" name="numerointroducido"> <br>
                        <input type="hidden" name="oportunidades" value="<?php echo $oportunidades ?>"> <br>
                        <input type="submit" value="Continuar">
                    </form>
                    <?php    
                    }
        }

                    ?>

</body>
</html>