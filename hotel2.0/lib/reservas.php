<?php
session_start();

require_once "libreria.php";

function crearReserva($nombreCliente, $telefonoCliente, $correoCliente, $fechaInicio, $fechaFin, &$almacenamiento)
{
    $reservas = obtenerReservasDePersistencia($almacenamiento);
    $reserva = [
        "codigo" => explode(".", gettimeofday(true))[0],
        "nombreCliente" => $nombreCliente,
        "telefono" => $telefonoCliente,
        "email" => $correoCliente,
        "fechaEntrada" => $fechaInicio,
        "fechaSalida" => $fechaFin,
        "habitaciones" => [],
        "total" => 0,
        "estado" => "Pendiente"
    ];
    $reservas[] = $reserva;
    guardarReservasAPersistencia($reservas, $almacenamiento);
    return $reserva;
}

function obtenerReservasDePersistencia(&$almacenamiento)
{
    $reservas = obtenerDePersistencia("reservas", $almacenamiento);
    if ($reservas === null) {
        $reservas = [];
        agregarAPersistencia("reservas", $reservas, $almacenamiento);
    }
    return $reservas;
}

function guardarReservasAPersistencia($reservas, &$almacenamiento)
{
    agregarAPersistencia("reservas", $reservas, $almacenamiento);
}

function obtenerReservaPorCodigo($codigoReserva, &$almacenamiento)
{
    $reservas = obtenerReservasDePersistencia($almacenamiento);
    foreach ($reservas as $reserva) {
        if ($reserva["codigo"] === $codigoReserva) {
            return $reserva;
        }
    }
    return null;
}

function actualizarReserva($reservaActualizada, &$almacenamiento)
{
    $reservas = obtenerReservasDePersistencia($almacenamiento);
    $nuevasReservas = [];
    foreach ($reservas as $reserva) {
        if ($reserva["codigo"] === $reservaActualizada["codigo"]) {
            $nuevasReservas[] = $reservaActualizada;
        } else {
            $nuevasReservas[] = $reserva;
        }
    }
    guardarReservasAPersistencia($nuevasReservas, $almacenamiento);
}

function calcularNoches($fechaInicio, $fechaFin)
{
    $entrada = new DateTime($fechaInicio);
    $salida = new DateTime($fechaFin);
    $diferencia = $entrada->diff($salida);
    return $diferencia->days;
}

function agregarHabitacionAReserva($codigoHabitacion, $codigoReserva, &$almacenamiento)
{
    $reserva = obtenerReservaPorCodigo($codigoReserva, $almacenamiento);
    $noches = calcularNoches($reserva["fechaEntrada"], $reserva["fechaSalida"]);

    $yaExiste = false;
    $habitacionesActualizadas = [];

    foreach ($reserva["habitaciones"] as $habitacion) {
        if ($codigoHabitacion === $habitacion["codigo"]) {
            $habitacionesActualizadas[] = $habitacion;
            $yaExiste = true;
        } else {
            $habitacionesActualizadas[] = $habitacion;
        }
    }

    if (!$yaExiste) {
        $habitacion = obtenerHabitacionDeCatalogo($codigoHabitacion, $almacenamiento);
        $habitacion["noches"] = $noches;
        $habitacion["subtotal"] = $noches * $habitacion["precio"];
        $reserva["habitaciones"][] = $habitacion;
    } else {
        $reserva["habitaciones"] = $habitacionesActualizadas;
    }

    $reserva["total"] = 0;
    foreach ($reserva["habitaciones"] as $habitacion) {
        $reserva["total"] += $habitacion["subtotal"];
    }

    actualizarReserva($reserva, $almacenamiento);
}

function quitarHabitacionDeReserva($codigoHabitacion, $codigoReserva, &$almacenamiento)
{
    $reserva = obtenerReservaPorCodigo($codigoReserva, $almacenamiento);
    $habitacionesActualizadas = [];

    foreach ($reserva["habitaciones"] as $habitacion) {
        if ($codigoHabitacion !== $habitacion["codigo"]) {
            $habitacionesActualizadas[] = $habitacion;
        }
    }

    $reserva["habitaciones"] = $habitacionesActualizadas;

    $reserva["total"] = 0;
    foreach ($reserva["habitaciones"] as $habitacion) {
        $reserva["total"] += $habitacion["subtotal"];
    }

    actualizarReserva($reserva, $almacenamiento);
}

function obtenerNumReservaActiva()
{
    if (isset($_SESSION["reservaActiva"])) {
        return $_SESSION["reservaActiva"];
    }
    return null;
}

function setNumReservaActiva($numeroReserva)
{
    $_SESSION["reservaActiva"] = $numeroReserva;
}

function cancelarReserva($numeroReserva, &$almacenamiento)
{
    $reserva = obtenerReservaPorCodigo($numeroReserva, $almacenamiento);
    $reserva["estado"] = "Cancelada";
    actualizarReserva($reserva, $almacenamiento);
    setNumReservaActiva(null);
}

function confirmarReserva($numeroReserva, &$almacenamiento)
{
    $reserva = obtenerReservaPorCodigo($numeroReserva, $almacenamiento);
    $reserva["estado"] = "Confirmada";

    foreach ($reserva["habitaciones"] as $habitacion) {
        $habitacionCatalogo = obtenerHabitacionDeCatalogo($habitacion["codigo"], $almacenamiento);
        $habitacionCatalogo["disponibles"] -= 1;
        actualizarHabitacion($habitacionCatalogo, $almacenamiento);
    }

    actualizarReserva($reserva, $almacenamiento);
    setNumReservaActiva(null);
}

function checkInReserva($numeroReserva, &$almacenamiento)
{
    $reserva = obtenerReservaPorCodigo($numeroReserva, $almacenamiento);
    $reserva["estado"] = "Check-in";
    actualizarReserva($reserva, $almacenamiento);
}

function checkOutReserva($numeroReserva, &$almacenamiento)
{
    $reserva = obtenerReservaPorCodigo($numeroReserva, $almacenamiento);
    $reserva["estado"] = "Check-out";
    actualizarReserva($reserva, $almacenamiento);
}

function enviarReserva($numeroReserva, &$almacenamiento)
{
    $reserva = obtenerReservaPorCodigo($numeroReserva, $almacenamiento);
    $reserva["estado"] = "Enviada";
    actualizarReserva($reserva, $almacenamiento);
}
