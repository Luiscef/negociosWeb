<!DOCTYPE html>
<html>

<head>
    <title>Capturar Texto del Docente</title>
</head>

<body>
    <h2>Ingresar Texto</h2>
    <form method="post" action="form.php">
        <textarea name="texto" rows="10" cols="80" placeholder="Pegue aqui el texto..."></textarea><br><br>
        <input type="submit" value="Procesar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once 'libreria.php';

        $texto = $_POST['texto'];
        $numeros = extraerCuentas($texto);

        echo "<h3>Numeros de cuenta encontrados:</h3><ul>";
        foreach ($numeros as $num) {
            echo "<li>$num</li>";
        }
        echo "</ul>";
    }
    ?>
</body>

</html>