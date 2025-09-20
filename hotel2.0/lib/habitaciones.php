<?php
function iniciarCatalogoHabitaciones()
{
    return [
        [
            "codigo" => "H001",
            "descripcion" => "Habitación Simple",
            "precio" => 50,
            "disponibles" => 10
        ],
        [
            "codigo" => "H002",
            "descripcion" => "Habitación Doble",
            "precio" => 80,
            "disponibles" => 8
        ],
        [
            "codigo" => "H003",
            "descripcion" => "Suite Junior",
            "precio" => 130,
            "disponibles" => 5
        ],
        [
            "codigo" => "H004",
            "descripcion" => "Suite Presidencial",
            "precio" => 270,
            "disponibles" => 2
        ]
    ];
}

function obtenerHabitaciones(&$almacenamiento)
{
    $catalogo = obtenerDePersistencia("habitaciones", $almacenamiento);
    if ($catalogo === null) {
        $catalogo = iniciarCatalogoHabitaciones();
        agregarAPersistencia("habitaciones", $catalogo, $almacenamiento);
    }
    return $catalogo;
}

function obtenerHabitacionDeCatalogo($cod, &$almacenamiento)
{
    $habitaciones = obtenerHabitaciones($almacenamiento);
    foreach ($habitaciones as $habitacion) {
        if ($habitacion["codigo"] === $cod) {
            return $habitacion;
        }
    }
    return null;
}

function actualizarHabitacion($habitacion, &$almacenamiento)
{
    $habitaciones = obtenerHabitaciones($almacenamiento);
    $nuevasHabitaciones = [];
    foreach ($habitaciones as $hab) {
        if ($hab["codigo"] === $habitacion["codigo"]) {
            $nuevasHabitaciones[] = $habitacion;
        } else {
            $nuevasHabitaciones[] = $hab;
        }
    }
    agregarAPersistencia("habitaciones", $nuevasHabitaciones, $almacenamiento);
}
