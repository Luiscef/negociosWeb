<?php require_once "libreria.php";

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Reserva de Hotel</title>
</head>

<body>
    <h2>Formulario de Reserva de Hotel</h2>
    <form method="POST" action="resultado.php">
        <label>Nombre del Cliente:</label><br>
        <input type="text" name="cliente" required><br><br>

        <label>Número de Personas:</label><br>
        <input type="number" name="personas" min="1" required><br><br>

        <label>Número de Habitaciones:</label><br>
        <input type="number" name="habitaciones" min="1" required><br><br>

        <label>Tipo de Habitacion:</label><br>
        <?php generarSelect('tipo', ['Sencilla', 'Doble', 'Suite']); ?><br><br>

        <label>¿Con vista al mar?</label><br>
        <?php generarSelect('vista', ['Sí', 'No']); ?><br><br>

        <label>¿Desayuno incluido?</label><br>
        <?php generarSelect('desayuno', ['Sí', 'No']); ?><br><br>

        <label>Días de Reserva:</label><br>
        <input type="number" name="dias" min="1" required><br><br>

        <input type="submit" value="Realizar Reserva">
    </form>
</body>

</html>