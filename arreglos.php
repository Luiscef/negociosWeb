<?php
$arrColores = array();

print_r($arrColores);
echo '<hr/>';

$arrColores = [1, 2, 3, 4];

print_r($arrColores);
echo '<hr/>';

$arrColores = [1, 2, 3, "rojo", "blue", "#fff", true];
print_r($arrColores);
echo '<hr/>';

$arrColores = ["Rojo", "Verde", 255, [255, 255, 255], "#fff"];
print_r($arrColores);
echo '<hr/>';

$arrayPseudoMatriz = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

echo $arrayPseudoMatriz[2][2];
echo '<hr/>';
/* el ordinal es un foolback


*/

$arrOrdinalNoOrdinal = array();

$arrOrdinalNoOrdinal[] = 2;

print_r($arrOrdinalNoOrdinal);
echo '<hr/>';

$arrOrdinalNoOrdinal[10] = 45;
print_r($arrOrdinalNoOrdinal);
echo '<hr/>';

$arrOrdinalNoOrdinal[] = 55;
print_r($arrOrdinalNoOrdinal);
echo '<hr/>';


$arrAsociativoEj = [
    [
        "nombre" => "Luis",
        "correo" => "enriquefranco2003@gmail.com",
        "telefono" => "234568523",
        "curso" => "Negocios Web"
    ],
    [
        "nombre" => "Jose",
        "correo" => "afsdqweazff@gmail.com",
        "telefono" => "431312",
        "curso" => "Portales Web I"
    ],
    [
        "nombre" => "A",
        "correo" => "asdadas@gmail.com",
        "telefono" => "21312321",
        "curso" => "Portales Web II"
    ],
];

print_r($arrAsociativoEj);
echo '<hr/>';
echo "<table border=\"1\">";
foreach ($arrAsociativoEj as $curso) {

    echo  "<tr>" .
        "<td>" . $curso["nombre"] . "</td>" .
        "<td> " . $curso["correo"] . " </td>" .
        " <td> " . $curso["telefono"] . " </td>" .
        "<td> " . $curso["curso"] . " </td>" .

        "</tr>";
}
echo "</table>";


echo "<table>";
foreach ($arrAsociativoEj as $curso) {

    echo  "<tr>";
    foreach ($curso as $llave => $valor) {
        echo "<td>" . $llave . " | " . $valor . "</td>";
    }

    "</tr>";
}
echo "</table>";
