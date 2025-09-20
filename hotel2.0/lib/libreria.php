<?php

require_once "data.php";
require_once "habitaciones.php";
require_once "reservas.php";

$almacenamiento = [];
if (!loadFromDisk($almacenamiento)) {
    $habitacionesIniciales = iniciarCatalogoHabitaciones($almacenamiento);
    agregarAPersistencia("habitaciones", $habitacionesIniciales, $almacenamiento);
};
