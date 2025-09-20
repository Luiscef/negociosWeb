<?php
require_once 'lib/funciones.php';

$etiquetas = obtenerEtiquetasExtras();
$camposExtras = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['identidad'])) {
    $identidad = trim($_POST['identidad']);
    $camposExtras = obtenerUltimos4NumerosDistintos($identidad);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Inscripción</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <h2>Formulario de Inscripción</h2>

    <?php if (empty($camposExtras)): ?>
        <form method="POST" action="formulario.php">
            <label>Ingrese su número de identidad:
                <input type="text" name="identidad" required>
            </label><br><br>
            <button type="submit">Continuar</button>
        </form>
    <?php else: ?>
        <form method="POST" action="registrar.php">
            <input type="hidden" name="identidad" value="<?= htmlspecialchars($identidad) ?>">

            <label>Nombre completo: <input type="text" name="nombre" required></label><br>
            <label>Correo electrónico: <input type="email" name="correo" required></label><br>
            <label>Contraseña: <input type="password" name="contrasena" required></label><br>
            <label>Teléfono: <input type="text" name="telefono" required></label><br>

            <label>Intereses:</label><br>
            <label><input type="checkbox" name="intereses[]" value="Muebles antiguos"> Muebles antiguos</label><br>
            <label><input type="checkbox" name="intereses[]" value="Joyería vintage"> Joyería vintage</label><br>
            <label><input type="checkbox" name="intereses[]" value="Arte clásico"> Arte clásico</label><br>

            <h4>Campos adicionales según identidad:</h4>
            <?php foreach ($camposExtras as $num): ?>
                <label><?= $etiquetas[$num] ?>:
                    <?php if ($num == 0): ?>
                        <input type="date" name="extra[0]">
                    <?php elseif ($num == 1 || $num == 5 || $num == 8): ?>
                        <input type="text" name="extra[<?= $num ?>]">
                    <?php elseif ($num == 2): ?>
                        <select name="extra[2]">
                            <option>Masculino</option>
                            <option>Femenino</option>
                            <option>Otro</option>
                        </select>
                    <?php elseif ($num == 3): ?>
                        <select name="extra[3]">
                            <option>Principiante</option>
                            <option>Intermedio</option>
                            <option>Experto</option>
                        </select>
                    <?php elseif ($num == 4 || $num == 6): ?>
                        <input type="url" name="extra[<?= $num ?>]">
                    <?php elseif ($num == 7): ?>
                        <textarea name="extra[7]" rows="3" cols="40"></textarea>
                    <?php elseif ($num == 9): ?>
                        <select name="extra[9]">
                            <option>Correo</option>
                            <option>SMS</option>
                            <option>App</option>
                        </select>
                    <?php endif; ?>
                </label><br>
            <?php endforeach; ?>

            <br><button type="submit">Registrarse</button>
        </form>
    <?php endif; ?>
</body>
</html>
