<?php
session_start();

if (isset($_SESSION["loan"])) {

    $LoanTable = isset($_SESSION["LoanTable"]) ? $_SESSION["LoanTable"] : array();
    $LastLoan = end($_SESSION["loan"]);
    $LastLoanJson = json_decode($LastLoan, true);

    $Existence = false;
    foreach ($LoanTable as $loan) {
        if ($loan['name'] == $LastLoanJson['name']) {
            $Existence = true;
            break;
        }
    }
    if (!$Existence) {
        $LoanTable[] = $LastLoanJson;
        $_SESSION["LoanTable"] = $LoanTable;
    }

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Loan Table</title>
        <link rel="stylesheet" href="report.css">
    </head>

    <body>

        <h1>Loan Table</h1>

        <a href="form.php">Form</a>
        <table border="1">
            <tr>
                <th>Nº de Cuota</th>
                <th>Monto de la Cuota</th>
                <th>Interés</th>
                <th>Capital</th>
                <th>Saldo</th>
            </tr>


            <?php
            $intCapitalAmount = $loan['CapitalAmount'];
            for ($i = 0; $i < $loan['Period']; $i++) {
                $intAmount = $loan['CapitalAmount'] / $loan['Period'];
                $intInterest = ($intCapitalAmount * $loan['AnnualInterest']) / 100;
                $emptyCapital = $intAmount - $intInterest;
                $intCapitalAmount -= $intAmount;
                if ($i === 0) {
                    $intCapitalAmount = $loan['CapitalAmount'] - $intInterest;
                }

            ?>
                <tr>
                    <th><?php echo $i + 1; ?></th>
                    <td><?php echo $intAmount; ?></td>
                    <td><?php echo $intInterest; ?></td>
                    <td><?php echo $emptyCapital; ?></td>
                    <td><?php echo $intCapitalAmount; ?></td>
                </tr>
            <?php } ?>


        <?php
    } else {
        echo "No loans available";
    }

        ?>
        </table>
    </body>

    </html>