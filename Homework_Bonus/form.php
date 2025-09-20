<?php

use Homework_Bonus\Loans\Loan;

require_once "vendor/autoload.php";

session_start();

$LastLoan = "";
if (isset($_POST["btnAdd"])) {
    $name = $_POST["name"];
    $CapitalAmount = $_POST["CapitalAmount"];
    $AnnualInterest = $_POST["AnnualInterest"];
    $Period = $_POST["Period"];
    $loan = new Loan($name, $CapitalAmount, $AnnualInterest, $Period);
    $_SESSION["loan"][] = $loan->toString();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amortizacion</title>
    <link rel="stylesheet" href="form.css">
</head>

<body>

    <div class="container">
        <a href="report.php">Amortizacion</a>
        <form action="form.php" method="post">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="Ed, Edd y Eddy" required><br><br>

            <label for="CapitalAmount">Capital</label>
            <input type="number" id="CapitalAmount" name="CapitalAmount" value="10000" required><br><br>

            <label for="AnnualInterest">Interes Anual en %:</label>
            <input type="number" id="AnnualInterest" name="AnnualInterest" value="8.9" required><br><br>

            <label for="Period">Plazo en meses</label>
            <input type="number" id="Period" name="Period" value="10" required><br><br>

            <button name="btnAdd">Agregar</button>
            <br>

        </form>
    </div>
    <div>
        <?php
        if (isset($_SESSION["loan"])) {
            $LastLoan = end($_SESSION["loan"]);
        }
        echo $LastLoan;
        ?>
    </div>
</body>

</html>