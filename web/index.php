<?php

include_once(dirname(__FILE__) . "/cabecera.php");

// Controlador
$barraUbi =
    [
        [
            "nombre" => "Inicio",
        ]
    ];

// Dibuja la plantilla de la vista
inicioCabecera("EXAMEN");
cabecera();
finCabecera();
inicioCuerpo("EXAMEN", $barraUbi);
cuerpo();  // Llamo a la vista
finCuerpo();
// **********************************************************


//vista
function cabecera() {}

//vista
function cuerpo()
{
?>
    <br>
    <h3>Examen PHP.</h3>
<?php
}
