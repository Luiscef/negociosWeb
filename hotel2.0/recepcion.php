<?php
require_once "lib/libreria.php";

// Procesar acciones de recepción
if (isset($_POST["btnConfirmar"])) {
    $codigoReserva = $_POST["codigo"];
    confirmarReserva($codigoReserva, $hotelStore);
}

if (isset($_POST["btnCheckIn"])) {
    $codigoReserva = $_POST["codigo"];
    checkInReserva($codigoReserva, $hotelStore);
}

if (isset($_POST["btnCheckOut"])) {
    $codigoReserva = $_POST["codigo"];
    checkOutReserva($codigoReserva, $hotelStore);
}

if (isset($_POST["btnCancelar"])) {
    $codigoReserva = $_POST["codigo"];
    cancelarReserva($codigoReserva, $hotelStore);
}

// Obtener y clasificar reservas
$listadoReservas = obtenerReservasDePersistencia($hotelStore);
$pendientesConfirmacion = [];
$confirmadas = [];
$enEstadia = [];
$finalizadas = [];
$anuladas = [];

// Buscar
$textoBusqueda = "";
if (isset($_POST["btnBuscar"]) && !empty($_POST["busqueda"])) {
    $textoBusqueda = strtolower(trim($_POST["busqueda"]));
}

foreach ($listadoReservas as $registro) {
    if (!empty($textoBusqueda)) {
        $coincide = false;
        if (
            strpos(strtolower($registro["codigo"]), $textoBusqueda) !== false ||
            strpos(strtolower($registro["nombreCliente"]), $textoBusqueda) !== false ||
            strpos(strtolower($registro["telefono"]), $textoBusqueda) !== false ||
            strpos(strtolower($registro["email"]), $textoBusqueda) !== false
        ) {
            $coincide = true;
        }
        if (!$coincide) continue;
    }

    switch ($registro["estado"]) {
        case "Enviada":
            $pendientesConfirmacion[] = $registro;
            break;
        case "Confirmada":
            $confirmadas[] = $registro;
            break;
        case "Check-in":
            $enEstadia[] = $registro;
            break;
        case "Check-out":
            $finalizadas[] = $registro;
            break;
        case "Cancelada":
            $anuladas[] = $registro;
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel de los Negocios Web</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>

<body>
    <header>
        <div>
            <h1>Hotel de los Negocios Web</h1>
        </div>
        <nav>
            <ul>
                <li><a href="recepcion.php">Panel de Recepción</a></li>
                <li><a href="cliente.php">Nueva Reserva</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Buscador -->
        <div class="busqueda">
            <form action="recepcion.php" method="post">
                <input type="text" name="busqueda" placeholder="Buscar por código, cliente, teléfono..."
                    value="<?php echo isset($_POST['busqueda']) ? htmlspecialchars($_POST['busqueda']) : ''; ?>">
                <button type="submit" name="btnBuscar">Buscar</button>
                <?php if (!empty($textoBusqueda)) { ?>
                    <a href="recepcion.php" style="margin-left: 1rem; color: #e74c3c;">Limpiar filtro</a>
                <?php } ?>
            </form>
        </div>

        <!-- Secciones de reservas -->
        <?php include 'secciones_reservas.php'; ?>

    </main>

    <footer>
        <p>&copy; 2025 Hotel de los Negocios Web</p>
    </footer>
</body>

</html>