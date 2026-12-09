<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../../datos/espacios.php");

// Controlador
$barraUbi =
    [
        [
            "nombre" => "Inicio",
            "enlace" => "/index.php"
        ],
        [
            "nombre" => "Modificar"
        ]
    ];

if (isset($_SESSION["espacios"])) {
    $ESPACIOS = $_SESSION["espacios"];
}

$espacioSeleccionado = null;
$datos = [];
$errores = [];

if (isset($_GET['indice']) && isset($ESPACIOS[$_GET['indice']])) {
    $indice = $_GET['indice'];
    $espacioSeleccionado = $ESPACIOS[$indice];
    $datos = [
        "iden" => $espacioSeleccionado->getIdentificacion(),
        "tipo" => $espacioSeleccionado->getTipo(),
        "superficie" => $espacioSeleccionado->getSuperficie(),
        "descripcion" => $espacioSeleccionado->getDescripcion()
    ];
}

// MODIFICAR
if (isset($_POST["mod"]) && $espacioSeleccionado !== null) {
    $datos["iden"] = mb_trim($_POST["iden"] ?? "");
    $datos["superficie"] = mb_trim($_POST["superficie"] ?? "");
    $datos["tipo"] = (int)($_POST["tipo"] ?? 0);

    // Se trabaja sobre una copia para no dejar cambios a medias
    $copia = clone $espacioSeleccionado;

    if ($copia->setIdentificacion($datos["iden"]) === "error") {
        $errores["Identificacion"] = "Identificacion no válida";
    } else if ($copia->setSuperficie($datos["superficie"]) === "error") {
        $errores["Superficie"] = "Superficie no válida";
    } else if ($copia->setTipo($datos["tipo"]) === "error") {
        $errores["Tipo"] = "Tipo no válido";
    }

    if (empty($errores)) {
        $ESPACIOS[$indice] = $copia;
        $_SESSION["espacios"] = $ESPACIOS;
        header("Location: /index.php");
        exit;
    }
}

// Dibuja la plantilla de la vista
inicioCabecera("MODIFICAR");
cabecera();
finCabecera();
inicioCuerpo("MODIFICAR", $barraUbi);
cuerpo($espacioSeleccionado, $errores, $datos);  // Llamo a la vista
finCuerpo();
// **********************************************************


//vista
function cabecera() {}

//vista
function cuerpo($espacioSeleccionado, $errores, $datos)
{
?>
    <?php if ($espacioSeleccionado === null) {
        echo "No se ha seleccionado un espacio válido" . PHP_EOL;
    } else { ?>
        <br>
        <h3>Modificar.</h3>
        <?php if (!empty($errores)) { // Mostrar los errores
            echo "<div class='error'>";
            foreach ($errores as $clave => $error) {
                echo "$clave => $error<br>" . PHP_EOL;
            }
            echo "</div>";
        } ?>
        <form action="" method="POST">
            <label for="">Identificación: </label>
            <input name="iden" type="text" placeholder="Identificación:" value="<?php echo $espacioSeleccionado->getIdentificacion() ?>">
            <br>
            <label for="">Superficie: </label>
            <input name="superficie" type="text" placeholder="Superficie:" value="<?php echo $espacioSeleccionado->getSuperficie() ?>">
            <br>
            <label for="">Tipo: </label>
            <select name="tipo" id="tipo">
                <? foreach (TipoEspacio::casos() as $value) {
                    if ($datos["tipo"] == $value) {
                        echo "<option selected value='" . $value->valor() . "'>{$value->descripcion()}</option>";
                    } else {
                        echo "<option value='" . $value->valor() . "'>{$value->descripcion()}</option>";
                    }
                } ?>
            </select>
            <br>
            <button name="mod">Modificar</button>
        </form>
    <?php
    }
    ?>
<?php
}
