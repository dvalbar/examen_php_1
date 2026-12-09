<?php

$ESPACIOS = [];

$arrayNombres1 = [
    0 => "humedad",
    1 => "tamanio",
    2 => "balcones"
];

$arrayValores1 = [
    0 => 40,
    1 => 70,
    2 => 1
];

$arrayNombres2 = [
    0 => "claridad",
    1 => "habitaciones",
    2 => "puertas"
];

$arrayValores2 = [
    0 => "si",
    1 => 2,
    2 => 9
];

$detalles1 = new Detalles(170.50, $arrayNombres1, $arrayValores1);
$detalles2 = new Detalles(999.99, $arrayNombres2, $arrayValores2);

$detalles1->anio_venta = 2007;

try {
    $espacio1 = new Espacio($detalles1,"Mi Espacio 1", 20, 200);
    $espacio2 = new Espacio($detalles2, "Mi Espacio 2", 14, 100);

    $ESPACIOS = [$espacio1, $espacio2];

} catch (Throwable $e) {
    echo $e->getMessage();
}
