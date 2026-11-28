<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Carga Reiterada De Una Pagina</h1>
    <h3>Adivina el numero</h3>

    <p>Adivine el numero que estoy pensando</p>
    <form action="adivina.php" method="post">
        <input type="hidden" name="numerointroducido" value="555"> <br>
        <input type="hidden" name="oportunidades" value="5"> <br>
        <input type="submit" value="Continuar">
    </form>
</body>
</html>