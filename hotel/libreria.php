<?php

function generarSelect($name, $opciones)
{
    echo "<select name='$name' required>";
    foreach ($opciones as $opcion) {
        echo "<option value='$opcion'>$opcion</option>";
    }
    echo "</select>";
}

function calcularReserva($datos)
{

    $precios = [
        'Sencilla' => 500,
        'Doble' => 1000,
        'Suite' => 3000,
        'Vista' => 350,
        'Desayuno' => 100,
    ];

    $precioBase = $precios[$datos['tipo']] ?? 0;
    $vista = ($datos['vista'] == 'Sí') ? $precios['Vista'] : 0;
    $desayuno = ($datos['desayuno'] == 'Sí') ? $precios['Desayuno'] * $datos['personas'] * $datos['dias'] : 0;

    $subTotal = ($precioBase + $vista) * $datos['habitaciones'] * $datos['dias'];
    $subTotal += $desayuno;

    $isr = $subTotal * 0.15;
    $hotelero = $subTotal * 0.18;
    $total = $subTotal + $isr + $hotelero;

    return [
        'cliente' => $datos['cliente'],
        'personas' => $datos['personas'],
        'habitaciones' => $datos['habitaciones'],
        'tipo' => $datos['tipo'],
        'vista' => $datos['vista'],
        'desayuno' => $datos['desayuno'],
        'dias' => $datos['dias'],
        'subTotal' => $subTotal,
        'isr' => $isr,
        'hotelero' => $hotelero,
        'total' => $total
    ];
}
