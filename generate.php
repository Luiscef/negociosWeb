<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'ecommerce');
define('DB_PASS', 'ecommerce');
define('DB_NAME', 'ecommerce');

// Función para conectar a la base de datos
function connectDB()
{
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }
    return $conn;
}

// Obtener listado de tablas
function getTables()
{
    $conn = connectDB();
    $result = $conn->query("SHOW TABLES");
    $tables = [];
    while ($row = $result->fetch_array()) {
        $tables[] = $row[0];
    }
    $conn->close();
    return $tables;
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate'])) {
    $tableName = $_POST['table_name'] ?? '';
    $namespace = $_POST['namespace'] ?? 'MiAplicacion';

    if (!empty($tableName)) {
        // Aquí iría la lógica para generar los archivos WW
        // (similar a la que te mostré en el script anterior)

        $message = "✓ Archivos WW generados exitosamente para la tabla $tableName";
    } else {
        $message = "Por favor selecciona una tabla";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de WW para Tablas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        select,
        input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        .success-message {
            color: #4CAF50;
            font-weight: bold;
            margin-top: 15px;
        }

        .code-block {
            background-color: #f8f8f8;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
            font-family: monospace;
            white-space: pre-wrap;
            margin-top: 20px;
            max-height: 300px;
            overflow-y: auto;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Generador de WW para Tablas</h1>

        <form method="post">
            <div class="form-group">
                <label for="namespace">Namespace:</label>
                <input type="text" id="namespace" name="namespace" value="<?= htmlspecialchars($_POST['namespace'] ?? 'MiAplicacion') ?>">
            </div>

            <div class="form-group">
                <label for="table_name">Tabla:</label>
                <select id="table_name" name="table_name" required>
                    <option value="">Seleccione una tabla</option>
                    <?php foreach (getTables() as $table): ?>
                        <option value="<?= htmlspecialchars($table) ?>" <?= isset($_POST['table_name']) && $_POST['table_name'] === $table ? 'selected' : '' ?>>
                            <?= htmlspecialchars($table) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="generate">Generar WW</button>
        </form>

        <?php if (isset($message)): ?>
            <div class="success-message"><?= htmlspecialchars($message) ?></div>

            <?php if (isset($_POST['table_name'])): ?>
                <h3>DAO Generado:</h3>
                <div class="code-block">
                    <?php
                    // Ejemplo de código generado (simulado)
                    echo htmlspecialchars('<?php

namespace Dao\\' . htmlspecialchars($_POST['namespace']) . '\\' . ucfirst($_POST['table_name']) . ';

use Dao\Table;

class ' . ucfirst($_POST['table_name']) . ' extends Table
{
    public static function insert($data)
    {
        $sql = "INSERT INTO ' . $_POST['table_name'] . ' (/* campos */) VALUES (:valores)";
        // Implementación real iría aquí
    }
    
    public static function update($data)
    {
        $sql = "UPDATE ' . $_POST['table_name'] . ' SET 
            campo1 = :valor1,
            campo2 = :valor2
            /* más campos */
        WHERE id = :id";
        // Implementación real iría aquí
    }
}');
                    ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>

</html>