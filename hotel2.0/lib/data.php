<?php

function agregarAPersistencia($clave, $valor, &$almacenamiento, $autoGuardar = true)
{
    $almacenamiento[$clave] = $valor;
    if ($autoGuardar) {
        guardarEnDisco($almacenamiento);
    }
}

function obtenerDePersistencia($clave, &$almacenamiento)
{
    if (isset($almacenamiento[$clave])) {
        return $almacenamiento[$clave];
    }
    return null;
}

function guardarEnDisco(&$almacenamiento)
{
    $archivoGuardar = fopen("hotelStore.json", "w");
    fwrite($archivoGuardar, json_encode($almacenamiento, JSON_PRETTY_PRINT));
    fclose($archivoGuardar);
}

function cargarDesdeDisco(&$almacenamiento)
{
    if (file_exists("hotelStore.json")) {
        $archivoLeer = fopen("hotelStore.json", "r");
        $contenidoJson = fread($archivoLeer, filesize("hotelStore.json"));
        $almacenamiento = json_decode($contenidoJson, true);
        return true;
    } else {
        return false;
    }
}
