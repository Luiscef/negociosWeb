<?php
function obtenerUltimos4NumerosDistintos($identidad) {
    $numeros = array_reverse(str_split($identidad));
    $distintos = [];

    foreach ($numeros as $n) {
        if (!in_array($n, $distintos)) {
            $distintos[] = $n;
        }
        if (count($distintos) === 4) break;
    }

    return array_map('intval', array_reverse($distintos));
}

function obtenerEtiquetasExtras() {
    return [
        0 => "Fecha de Nacimiento",
        1 => "Dirección",
        2 => "Género",
        3 => "Nivel de experiencia",
        4 => "Redes Sociales",
        5 => "Número de Membresía",
        6 => "Foto de Perfil (URL)",
        7 => "Comentarios/Intereses",
        8 => "Idiomas hablados",
        9 => "Preferencia de notificaciones"
    ];
}

function validarYLimpiarEntrada($entrada, $camposObligatorios) {
    $datosLimpiados = [];

    foreach ($camposObligatorios as $campo) {
        if (empty($entrada[$campo])) {
            return false;
        }
        $datosLimpiados[$campo] = htmlspecialchars(trim($entrada[$campo]));
    }

    return $datosLimpiados;
}

function limpiarArrayTexto($arreglo) {
    $resultado = [];
    foreach ($arreglo as $clave => $valor) {
        $resultado[$clave] = htmlspecialchars(trim($valor));
    }
    return $resultado;
}
