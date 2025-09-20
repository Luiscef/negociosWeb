<?php
$intOperando1 = 0;
$intOperando2 = 0;
$resultado = 0;
$txtOperador = "";
$factorial = 1;

if (isset($_POST["btnAdd"])) {
    $txtOperador = "ADD";
} elseif (isset($_POST["btnSub"])) {
    $txtOperador = "SUB";
} elseif (isset($_POST["btnMul"])) {
    $txtOperador = "MUL";
} elseif (isset($_POST["btnDiv"])) {
    $txtOperador = "DIV";
} elseif (isset($_POST["btnFac"])) {
    $txtOperador = "FAC";
} else {
    $txtOperador = "";
}

if ($txtOperador !== "") {

    $intOperando1 = intval($_POST["intOperando1"]);
    $intOperando2 = intval($_POST["intOperando2"]);

    switch ($txtOperador) {
        case "ADD":
            $resultado = "La suma de " . $intOperando1 . " y " . $intOperando2 . " es " . ($intOperando1 + $intOperando2);
            break;
        case "SUB":
            $resultado = "La resta de " . $intOperando1 . " y " . $intOperando2 . " es " . ($intOperando1 - $intOperando2);
            break;
        case "MUL":
            $resultado = "La multiplicacion de " . $intOperando1 . " y " . $intOperando2 . " es " . ($intOperando1 * $intOperando2);
            break;
        case "DIV":
            if ($intOperando2 !== 0) {
                $resultado = "La division de " . $intOperando1 . " y " . $intOperando2 . " es " . ($intOperando1 / $intOperando2);
            } else {
                $resultado = "No se puede dividir por 0";
            }

            break;
        case "FAC":
            if (($intOperando1 + $intOperando2) < 0) {
                return "No existe el factorial de un negativo";
            } else {
                for ($i = 1; $i <= ($intOperando1 + $intOperando2); $i++) {
                    $factorial *= $i;
                }
                $resultado = "El factorial de " . ($intOperando1 + $intOperando2) . " (suma de " . $intOperando1 . " y " . $intOperando2 . ") es " . $factorial;
            }

            break;
        default:
            $resultado = "Este mensaje nunca debe suceder";
    }
}



?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Calculadora</h1>
    <form action="calculadora.php" method="post">
        <div>
            <label for="intOperando1">Operando 1</label>
            <input type="number" name="intOperando1" id="intOperando1" value="<?php echo $intOperando1; ?>">
        </div>
        <div>
            <label for="intOperando2">Operando 2</label>
            <input type="number" name="intOperando2" id="intOperando2" value="<?php echo $intOperando2; ?>">
        </div>
        <div>
            <button type="submit" name="btnAdd" value="sum">Sumar</button>
            &nbsp;
            <button type="submit" name="btnSub" value="sub">Restar</button>
            &nbsp;
            <button type="submit" name="btnMul" value="mul">Multiplicar</button>
            &nbsp;
            <button type="submit" name="btnDiv" value="div">Dividir</button>
            &nbsp;
            <button type="submit" name="btnFac" value="div">Factorial de la suma</button>
            &nbsp;
        </div>

    </form>
    <section>
        <?php if ($resultado) {
            echo $resultado;
        }
        echo "<ol>";
        for ($i = 0; $i < 100; $i++) {
            echo '<li class="">Iterando ' . $i . '</li>';
        }
        echo "</ol>";
        $i = 0;
        while ($i < 100) {
            echo '<div>Iterando while ' . $i . '</div>';
            $i++;
        }

        $i = 101;
        do {
            echo '<div>Iterando do while ' . $i . '</div>';
            $i++;
        } while ($i < 100)

        ?>
    </section>
</body>

</html>