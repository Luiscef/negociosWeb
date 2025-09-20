<!--   
2/6/2025 Docker dejo de funcionar y no muestra nada en el navegador

-->



<?php
require_once "lib/libreria.php";
$listaHabitaciones = obtenerHabitaciones($tiendaHotel);
$codigoReservaActual = obtenerNumReservaActiva();
$infoReserva = null;

if ($codigoReservaActual) {
    $infoReserva = obtenerReservaPorCodigo($codigoReservaActual, $tiendaHotel);
}

if (isset($_POST["btnNuevaReserva"])) {
    $clienteNombre = $_POST["nombre"];
    $clienteTelefono = $_POST["telefono"];
    $clienteCorreo = $_POST["email"];
    $entradaFecha = $_POST["fechaEntrada"];
    $salidaFecha = $_POST["fechaSalida"];

    if (strtotime($entradaFecha) >= strtotime($salidaFecha)) {
        $mensajeError = "La fecha de salida debe ser posterior a la fecha de entrada";
    } else {
        $infoReserva = crearReserva($clienteNombre, $clienteTelefono, $clienteCorreo, $entradaFecha, $salidaFecha, $tiendaHotel);
        setNumReservaActiva($infoReserva["codigo"]);
        $codigoReservaActual = $infoReserva["codigo"];
    }
}

if (isset($_POST["btnAddHabitacion"])) {
    $codigoHabitacion = $_POST["codigo"];
    if ($_POST["numreserva"] === $codigoReservaActual) {
        agregarHabitacionAReserva($codigoHabitacion, $codigoReservaActual, $tiendaHotel);
    }
    $infoReserva = obtenerReservaPorCodigo($codigoReservaActual, $tiendaHotel);
}

if (isset($_POST["btnRemoveHabitacion"])) {
    $codigoHabitacion = $_POST["codigo"];
    if ($_POST["numreserva"] === $codigoReservaActual) {
        quitarHabitacionDeReserva($codigoHabitacion, $codigoReservaActual, $tiendaHotel);
    }
    $infoReserva = obtenerReservaPorCodigo($codigoReservaActual, $tiendaHotel);
}

if (isset($_POST["btnEnviar"])) {
    enviarReserva($codigoReservaActual, $tiendaHotel);
    $infoReserva = obtenerReservaPorCodigo($codigoReservaActual, $tiendaHotel);
}

if (isset($_POST["btnCancelar"])) {
    cancelarReserva($codigoReservaActual, $tiendaHotel);
    $infoReserva = null;
    $codigoReservaActual = null;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel de los Negocios Web</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>

<body>
    <header>
        <div>
            <h1>Hotel de los Negocios Web</h1>
        </div>
        <nav>
            <ul>
                <li>
                    <a href="recepcion.php">Panel de Recepción</a>
                </li>
            </ul>
        </nav>
    </header>
    <main>
        <section>
            <?php
            if (isset($mensajeError)) {
                echo "<div style='color: red; font-weight: bold; margin-bottom: 1rem;'>$mensajeError</div>";
            }

            if ($codigoReservaActual) {
                if ($infoReserva["estado"] === "Enviada") {
            ?>
                    <div class="reserva-final">
                        <h2>Reserva Enviada - Código: <?php echo $infoReserva["codigo"]; ?></h2>
                        <div class="info-cliente">
                            <p><strong>Cliente:</strong> <?php echo $infoReserva["nombreCliente"]; ?></p>
                            <p><strong>Teléfono:</strong> <?php echo $infoReserva["telefono"]; ?></p>
                            <p><strong>Email:</strong> <?php echo $infoReserva["email"]; ?></p>
                            <p><strong>Entrada:</strong> <?php echo $infoReserva["fechaEntrada"]; ?></p>
                            <p><strong>Salida:</strong> <?php echo $infoReserva["fechaSalida"]; ?></p>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Habitación</th>
                                    <th>Noches</th>
                                    <th>Precio/Noche</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($infoReserva) {
                                    foreach ($infoReserva["habitaciones"] as $habitacionSeleccionada) { ?>
                                        <tr>
                                            <td><?php echo $habitacionSeleccionada["codigo"]; ?></td>
                                            <td><?php echo $habitacionSeleccionada["descripcion"]; ?></td>
                                            <td class="right"><?php echo $habitacionSeleccionada["noches"]; ?></td>
                                            <td class="right">L<?php echo $habitacionSeleccionada["precio"]; ?></td>
                                            <td class="right">L<?php echo $habitacionSeleccionada["subtotal"]; ?></td>
                                        </tr>
                                <?php }
                                } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="right"><strong>Total: </strong></td>
                                    <td class="right"><strong>L<?php if ($infoReserva) {
                                                                    echo $infoReserva["total"];
                                                                } ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                        <div style="margin-top: 1rem;">
                            <a href="cliente.php" onclick="<?php setNumReservaActiva(null); ?>">Nueva Reserva</a>
                        </div>
                    </div>

                <?php } else { ?>

                    <div class="habitaciones">
                        <h2>Seleccionar Habitaciones</h2>
                        <div class="info-reserva">
                            <p><strong>Cliente:</strong> <?php echo $infoReserva["nombreCliente"]; ?></p>
                            <p><strong>Entrada:</strong> <?php echo $infoReserva["fechaEntrada"]; ?> | <strong>Salida:</strong> <?php echo $infoReserva["fechaSalida"]; ?></p>
                            <p><strong>Noches:</strong> <?php echo calcularNoches($infoReserva["fechaEntrada"], $infoReserva["fechaSalida"]); ?></p>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Tipo de Habitación</th>
                                    <th>Precio/Noche</th>
                                    <th>Disponibles</th>
                                    <th>&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($listaHabitaciones as $habitacionCatalogo) { ?>
                                    <tr>
                                        <td><?php echo $habitacionCatalogo["codigo"]; ?></td>
                                        <td><?php echo $habitacionCatalogo["descripcion"]; ?></td>
                                        <td class="right">L<?php echo $habitacionCatalogo["precio"]; ?></td>
                                        <td class="center"><?php echo $habitacionCatalogo["disponibles"]; ?></td>
                                        <td class="center">
                                            <?php if ($habitacionCatalogo["disponibles"] > 0) { ?>
                                                <form action="cliente.php" method="post">
                                                    <input type="hidden" value="<?php echo $habitacionCatalogo["codigo"]; ?>" name="codigo" />
                                                    <input type="hidden" value="<?php echo $codigoReservaActual; ?>" name="numreserva" />
                                                    <button type="submit" name="btnAddHabitacion">Agregar</button>
                                                </form>
                                            <?php } else { ?>
                                                <span style="color: #999;">No disponible</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="reserva">
                        <h2>Reserva Actual</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Habitación</th>
                                    <th>Noches</th>
                                    <th>Precio/Noche</th>
                                    <th>&nbsp;</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($infoReserva && !empty($infoReserva["habitaciones"])) {
                                    foreach ($infoReserva["habitaciones"] as $habitacionSeleccionada) { ?>
                                        <tr>
                                            <td><?php echo $habitacionSeleccionada["codigo"]; ?></td>
                                            <td><?php echo $habitacionSeleccionada["descripcion"]; ?></td>
                                            <td class="right"><?php echo $habitacionSeleccionada["noches"]; ?></td>
                                            <td class="right">L<?php echo $habitacionSeleccionada["precio"]; ?></td>
                                            <td class="center">
                                                <form action="cliente.php" method="post">
                                                    <input type="hidden" value="<?php echo $habitacionSeleccionada["codigo"]; ?>" name="codigo" />
                                                    <input type="hidden" value="<?php echo $codigoReservaActual; ?>" name="numreserva" />
                                                    <button type="submit" name="btnRemoveHabitacion">Quitar</button>
                                                </form>
                                            </td>
                                            <td class="right">L<?php echo $habitacionSeleccionada["subtotal"]; ?></td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="6" class="center" style="color: #999; font-style: italic;">
                                            No hay habitaciones seleccionadas
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="right"><strong>Total: </strong></td>
                                    <td class="right"><strong>L<?php if ($infoReserva) {
                                                                    echo $infoReserva["total"];
                                                                } ?></strong></td>
                                </tr>
                                <tr>
                                    <td colspan="6" class="right">
                                        <form action="cliente.php" method="post">
                                            <?php if ($infoReserva && !empty($infoReserva["habitaciones"])) { ?>
                                                <button type="submit" name="btnEnviar">Enviar Reserva</button>
                                                &nbsp;
                                            <?php } ?>
                                            <button type="submit" name="btnCancelar">Cancelar</button>
                                        </form>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php }
            } else { ?>
                <div class="nueva-reserva">
                    <h2>Nueva Reserva</h2>
                    <form action="cliente.php" method="post">
                        <div class="form-group">
                            <label for="nombre">Nombre del Cliente:</label>
                            <input type="text" name="nombre" id="nombre" required />
                        </div>
                        <div class="form-group">
                            <label for="telefono">Teléfono:</label>
                            <input type="tel" name="telefono" id="telefono" required />
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" name="email" id="email" required />
                        </div>
                        <div class="form-group">
                            <label for="fechaEntrada">Fecha de Entrada:</label>
                            <input type="date" name="fechaEntrada" id="fechaEntrada" required min="<?php echo date('Y-m-d'); ?>" />
                        </div>
                        <div class="form-group">
                            <label for="fechaSalida">Fecha de Salida:</label>
                            <input type="date" name="fechaSalida" id="fechaSalida" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" />
                        </div>
                        <div class="form-group">
                            <button type="submit" name="btnNuevaReserva">Iniciar Reserva</button>
                        </div>
                    </form>
                </div>
            <?php } ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Hotel de los Negocios Web</p>
    </footer>
</body>

</html>