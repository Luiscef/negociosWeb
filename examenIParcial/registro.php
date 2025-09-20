<?php
require_once 'lib/libreria.php';

$archivo = 'inscritos.json';

$campos = ['nombre', 'correo', 'contrasena', 'telefono', 'identidad'];
$datos = validarYLimpiarEntrada($_POST, $campos);

if (!$datos || !isset($_POST['intereses'])) {
    echo "Faltan campos obligatorios o intereses. <a href='formulario.php'>Volver</a>";
    exit;
}

$nuevoRegistro = [
    "nombre" => $datos['nombre'],
    "correo" => $datos['correo'],
    "contrasena" => password_hash($datos['contrasena'], PASSWORD_DEFAULT),
    "telefono" => $datos['telefono'],
    "identidad" => $datos['identidad'],
    "intereses" => limpiarArrayTexto($_POST['intereses']),
    "extras" => isset($_POST['extra']) ? limpiarArrayTexto($_POST['extra']) : []
];

$registros = [];
if (file_exists($archivo)) {
    $contenido = file_get_contents($archivo);
    $registros = json_decode($contenido, true) ?? [];
}
$registros[] = $nuevoRegistro;

file_put_contents($archivo, json_encode($registros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header('Location: registros.php');
exit;
