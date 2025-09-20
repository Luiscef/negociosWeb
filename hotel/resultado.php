<?php
require_once "libreria.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $datos = [
        'cliente' => $_POST['cliente'],
        'personas' => (int)$_POST['personas'],
        'habitaciones' => (int)$_POST['habitaciones'],
        'tipo' => $_POST['tipo'],
        'vista' => $_POST['vista'],
        'desayuno' => $_POST['desayuno'],
        'dias' => (int)$_POST['dias'],
    ];

    $reserva = calcularReserva($datos);
} else {
    header('Location: formulario.php');
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Resumen de Reserva</title>
</head>

<body>
    <h2>Resumen de la Reserva</h2>
    <table>
        <tr>
            <th>Cliente</th>
            <td><?= htmlspecialchars($reserva['cliente']) ?></td>
        </tr>
        <tr>
            <th>Personas</th>
            <td><?= $reserva['personas'] ?></td>
        </tr>
        <tr>
            <th>Habitaciones</th>
            <td><?= $reserva['habitaciones'] ?></td>
        </tr>
        <tr>
            <th>Tipo de Habitación</th>
            <td><?= $reserva['tipo'] ?></td>
        </tr>
        <tr>
            <th>Vista al Mar</th>
            <td><?= $reserva['vista'] ?></td>
        </tr>
        <tr>
            <th>Desayuno Incluido</th>
            <td><?= $reserva['desayuno'] ?></td>
        </tr>
        <tr>
            <th>Dias</th>
            <td><?= $reserva['dias'] ?></td>
        </tr>
        <tr>
            <th>Subtotal</th>
            <td>L. <?= number_format($reserva['subTotal'], 2) ?></td>
        </tr>
        <tr>
            <th>ISV (15%)</th>
            <td>L. <?= number_format($reserva['isr'], 2) ?></td>
        </tr>
        <tr>
            <th>Impuesto Hotelero (18%)</th>
            <td>L. <?= number_format($reserva['hotelero'], 2) ?></td>
        </tr>
        <tr>
            <th>Total</th>
            <td><strong>L. <?= number_format($reserva['total'], 2) ?></strong></td>
        </tr>
    </table>
    <br>
    <a href="formulario.php">Hacer otra reserva</a>
</body>

</html>