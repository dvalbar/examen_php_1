<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../../datos/espacios.php");

if (isset($_SESSION["espacios"])) {
    $ESPACIOS = $_SESSION["espacios"];
}

$indice = $_GET["indice"] ?? "";

$marcado = !empty($_GET["marcado"]);

// No se ha marcado el checkbox, se descargar el .txt
if (!$marcado) {

    header("Content-Type: text/plain; charset=utf-8");

    header('Content-Disposition: attachment; filename="espacio.txt"');

    if (isset($ESPACIOS[$indice])) {
        $espacio = $ESPACIOS[$indice];

        echo "Identificación: " . $espacio->getIdentificacion() . "\n";
        echo "Tipo: " . $espacio->getTipo() . "\n";
        echo "Superficie: " . $espacio->getSuperficie() . "\n";
        echo "Descripción: " . $espacio->getDescripcion() . "\n\n";

        echo "Detalles:\n";

        foreach ($espacio->getDetallesClave() as $nombreDetalle) {
            echo $nombreDetalle . "\n";
        }
    } else {
        echo "El espacio indicado no es válido";
    }

    exit;
} else { // Se ha marcado el checkbox, se crea el fichero .csv
    guardarEstancia($ESPACIOS);
    header("Location: /index.php");
}

// Funciones

/**
 * Función para guardar una estancia
 *
 * @param array $datos Array con los espacios
 * @return boolean
 */
function guardarEstancia(array $datos): bool
{
    $caracteres = [
        'a',
        'b',
        'c',
        'd',
        'e',
        'f',
        'g',
        'h',
        'i',
        'j',
        'k',
        'l',
        'm',
        'n',
        'o',
        'p',
        'q',
        'r',
        's',
        't',
        'u',
        'v',
        'w',
        'x',
        'y',
        'z',
        'A',
        'B',
        'C',
        'D',
        'E',
        'F',
        'G',
        'H',
        'I',
        'J',
        'K',
        'L',
        'M',
        'N',
        'O',
        'P',
        'Q',
        'R',
        'S',
        'T',
        'U',
        'V',
        'W',
        'X',
        'Y',
        'Z',
        '0',
        '1',
        '2',
        '3',
        '4',
        '5',
        '6',
        '7',
        '8',
        '9'
    ];

    $nombre = "";

    for ($i = 0; $i < 7; $i++) {
        $numAleatorio = mt_rand(0, count($caracteres) - 1);
        $nombre .= $caracteres[$numAleatorio];
    }

    $nombre .= ".csv"; // Extensión .csv

    // Ruta en la que se guardará el fichero
    $ruta = RUTABASE . "/datos";

    // Si no existe la ruta se crea
    if (!file_exists($ruta))
        mkdir($ruta);

    $ruta .= "/$nombre";

    // Se abre el fichero para escritura

    // Si existe se borra el contenido
    $fic = fopen($ruta, "w");
    if (!$fic) {
        return false;
    }

    // Se recorre el array con los datos
    foreach ($datos as $espacio) {
        $linea = $espacio->getIdentificacion();

        // Se escribe
        fputs($fic, $linea . PHP_EOL);
    }

    // Se cierra el fichero
    fclose($fic);
    return true;
}
