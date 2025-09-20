<?php
function extraerCuentas($texto)
{
    // Dividir el texto usando preg_split y luego filtrar solo números de cuenta (6 o más dígitos)
    $partes = preg_split('/\D+/', $texto); // Divide usando todo lo que no sea un dígito
    $cuentas = array_filter($partes, function ($item) {
        return strlen($item) >= 13;
    });
    return $cuentas;
}
