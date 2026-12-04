<?php
error_reporting(0);

date_default_timezone_set("Europe/Madrid");

define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); // en "produccion o en desarrollo
define("MODO_TRABAJO", "desarrollo"); // en "produccion o en desarrollo

if (MODO_TRABAJO == "produccion")
    error_reporting(0);
else
    error_reporting(E_ALL);

// Autoloader unificado
spl_autoload_register(function ($clase) {
    $rutas = [
        RUTABASE . '/scripts/clases/',
        RUTABASE . '/aplicacion/clases/'
    ];

    foreach ($rutas as $ruta) {
        $fichero = $ruta . $clase . '.php';
        if (file_exists($fichero)) {
            require_once($fichero);
            return; // Detiene la función en cuanto encuentra y carga la clase
        }
    }

    // Solo lanza la excepción si ha buscado en todas las rutas y no está
    throw new Exception("La clase $clase no se ha encontrado.");
});

include(RUTABASE . "/aplicacion/plantilla/plantilla.php");

// Creo todos los objetos que necesita mi aplicación

include_once(RUTABASE . "/scripts/librerias/validacion.php");

// Abrir la sesión
session_start();

// Para implementarlo se aconseja crear en el fichero cabecera.php una instancia de ACLArray y
// otra de Acceso
$acl = new ACLArray();
$acceso = new Acceso();
