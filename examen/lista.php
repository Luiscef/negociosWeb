<?php
$archivo = 'inscritos.json';

$registros = [];
if (file_exists($archivo)) {
    $contenido = file_get_contents($archivo);
    $registros = json_decode($contenido, true) ?? [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Inscritos</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <h2>Listado de Inscripciones</h2>
    <?php if (empty($registros)): ?>
        <p>No hay inscripciones registradas aún.</p>
    <?php else: ?>
        <table border="1" cellpadding="5">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Identidad</th>
                    <th>Intereses</th>
                    <th>Extras</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $registro): ?>
                    <tr>
                        <td><?= htmlspecialchars($registro['nombre']) ?></td>
                        <td><?= htmlspecialchars($registro['correo']) ?></td>
                        <td><?= htmlspecialchars($registro['telefono']) ?></td>
                        <td><?= htmlspecialchars($registro['identidad']) ?></td>
                        <td>
                            <ul>
                                <?php foreach ($registro['intereses'] as $interes): ?>
                                    <li><?= htmlspecialchars($interes) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                        <td>
                            <?php if (!empty($registro['extras'])): ?>
                                <ul>
                                    <?php foreach ($registro['extras'] as $clave => $valor): ?>
                                        <li><strong><?= $clave ?>:</strong> <?= htmlspecialchars($valor) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                Sin extras
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <br>
    <a href="formulario.php">Volver al formulario</a>
</body>
</html>
