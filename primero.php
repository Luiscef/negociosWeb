<?php
$txtNombre = "";
$txtEdad = 0;
$txtMessage = "";
if (isset($_POST["btnProcesar"])) {
    $txtEdad = $_POST["txtEdad"];
    $txtNombre = $_POST["txtNombre"];
    $txtMessage = "Hola " . $txtNombre . ", tu edad es " . $txtEdad;
}


?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Script de PHP</title>
</head>

<body>
    <h1>Captura de Datos</h1>
    <form action="primero.php" method="post">
        <div>
            <label for="txtNombre">Nombre Completo:</label>
            <input type="text" name="txtNombre" id="txtNombre"
                placeholder="ej. John Lennon"
                value="<?php echo $txtNombre; ?>" />
        </div>
        <div>
            <label for="txtEdad">Edad:</label>
            <input type="number" name="txtEdad" id="txtEdad" value="<?php echo $txtEdad; ?>">
        </div>
        <div>
            <button type="submit" name="btnProcesar" value="Procesar">Procesar</button>
        </div>
    </form>
    <?php if ($txtMessage != "") { ?>
        <section>
            <?php echo $txtMessage; ?>
        </section>
    <?php } ?>
</body>

</html>