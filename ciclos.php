<?php
$veces = 0;

if (isset($_POST['iterar_inverso'])) {
    $veces = intval($_POST['veces']);

    for ($i = $veces; $i >= 1; $i--) {
        echo "<div>";
        for ($j = 0; $j < $i; $j++) {
            echo "Hola mundo ";
        }
        echo "</div>";
    }
} else {
    echo "Ingresa un número y presiona el botón";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<form method="post">
    <label for="veces">Número de veces:</label>
    <input type="number" id="veces" name="veces" min="1" value="<?php echo $veces ?>">
    <button type="submit" name="iterar_inverso">Iterar Inverso</button>
</form>

<body>

</body>

</html>