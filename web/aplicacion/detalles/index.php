<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../../datos/espacios.php");

//controlador
$barraUbi =
    [
        [
            "nombre" => "Inicio",
        ],
    ];

if (isset($_SESSION["espacios"])) {
    $ESPACIOS = $_SESSION["espacios"];
}

// =============================================================================================
// COOKIE
$numIncrementar = 0;

// Preguntar si existe la cookie, si existe numIncremento es igual a el valor de la cookie
if (isset($_COOKIE['numIncremento'])) {
    $numIncrementar = (int)$_COOKIE['numIncremento'];
} else { // Si no existe la cookie, el numIncremento será 0
    $numIncrementar = 0;
}

// Generamos un número random por cada vez que se pulse el botón
if (isset($_POST["incrementar"])) {
    $numRandom = rand(25, 100);
    $numIncrementar += $numRandom;

    // Si es par, se registra usuario DIRECTIVO, con permiso 5
    if ($numIncrementar % 2 == 0) {
        $acceso->registrarUsuario("DIRECTIVO", "Directivo", [5 => true]);
    } else { // Si es impar, se registra usuario TRABAJADOR, sin permisos
        $acceso->registrarUsuario("TRABAJADOR", "Trabajador", []);
    }
}

// Y se crea la cookie con el numIncremento como valor
setcookie("numIncremento", (string)$numIncrementar, time() + 60 * 60 * 24 * 2, "/");

// echo $numIncrementar; Este echo es para ver el número de la cookie y hacer las pruebas

// Si se pulsa el botón cerrar sesión
if (isset($_POST["cerrarSesion"])) {
    $acceso->quitarRegistroUsuario(); // Se cierra la sesión
}
// =============================================================================================

// MODIFICAR ESPACIO
$arrayErroresMod = [];

if (isset($_POST["mod"])) {
    if ($_POST["mod"] !== "") {
        if (isset($_POST["modificar"])) {
            header("Location: /aplicacion/detalles/modificar.php?indice=" . $_POST["mod"]);
            exit;
        }
    } else {
        $arrayErroresMod["Modificar"] = "Selecciona una opción válida";
    }
}

$arrayErroresDescargar = [];

// DESCARGAR ESPACIO
if (isset($_POST["descargar"])) {
    if (isset($_POST["espacio"])) {
        if (isset($_POST["fichero"])) {
            header("Location: /aplicacion/detalles/descargar.php?indice=" . $_POST["espacio"] . "&marcado=" . $_POST["fichero"]);
            exit;
        } else {
            header("Location: /aplicacion/detalles/descargar.php?indice=" . $_POST["espacio"]);
            exit;
        }
    } else {
        $arrayErroresDescargar["Descargar"] = "Selecciona una opción válida";
    }
}

//dibuja la plantilla de la vista
inicioCabecera("PÁGINA PRINCIPAL");
cabecera();
finCabecera();
inicioCuerpo("PÁGINA PRINCIPAL", $barraUbi);
cuerpo($acceso, $ESPACIOS, $arrayErroresMod, $arrayErroresDescargar);  //llamo a la vista
finCuerpo();
// **********************************************************


//vista
function cabecera()
{
    // Fin del PHP
?>
    <!-- Esto va en el HEAD -->
<?php
    // Inicio del PHP
}

//vista
function cuerpo(Acceso $acceso, array $ESPACIOS, array $arrayErroresMod, array $arrayErroresDescargar)
{
?>
    <br>
    <h3>Página principal.</h3>
    <br>

    <!-- Formulario Iniciar Sesión -->
    <form action="" method="POST">
        <h3>Iniciar sesión.</h3>

        <button name="incrementar">Iniciar sesión</button>

        <?php if ($acceso->hayUsuario()) { ?>
            <?php echo htmlspecialchars($acceso->getNombre()); ?>
            <button name="cerrarSesion">Cerrar sesión</button>
        <?php } else { ?>
            <?php
            echo "Sin usuario";
            ?>
        <?php } ?>
    </form>

    <br>

    <!-- TextArea Espacios -->
    <h3>Mis Espacios.</h3>
    <textarea readonly rows="25" cols="80" id="textAreaEspacios"><?php
        foreach ($ESPACIOS as $espacio) {
            echo "Identificación: " . $espacio->getIdentificacion() . "\n";
            echo "Tipo: " . $espacio->getTipo() . "\n";
            echo "Superficie: " . $espacio->getSuperficie() . "\n";
            echo "Descripción: " . $espacio->getDescripcion() . "\n\n";

            echo "Detalles:\n";

            $contador = 0;
            foreach ($espacio->getDetallesClave() as $nombreDetalle) {
                if ($contador < 2 || $acceso->hayUsuario() && $acceso->puedePermiso(5)) {
                    echo $nombreDetalle . "\n";
                    $contador++;
                }
            }

            echo "\n\n";
        }
        ?></textarea>
    <br>

    <!-- Formulario Modificar -->
    <form action="" method="POST">
        <?php if (!empty($arrayErroresMod)) { // Mostrar los errores
            echo "<div class='error'>";
            foreach ($arrayErroresMod as $clave => $error) {
                echo "$clave => $error<br>" . PHP_EOL;
            }
            echo "</div>";
        } ?>

        <h3>Modifica Espacios.</h3>

        <select name="mod" id="mod">
            <option value="">Elige un espacio</option>
            <?
            foreach ($ESPACIOS as $key => $espacio) {
                echo "<option value='$key'>{$espacio->getDescripcion()}</option>";
            }
            echo "<option value='3'>ERROR PROVOCADO</option>";
            ?>
        </select>

        <button name="modificar">Modificar</button>
    </form>

    <br>

    <!-- Formulario Decargar Espacio -->
    <form action="" method="POST">
        <?php if (!empty($arrayErroresDescargar)) { // Mostrar los errores
            echo "<div class='error'>";
            foreach ($arrayErroresDescargar as $clave => $error) {
                echo "$clave => $error<br>" . PHP_EOL;
            }
            echo "</div>";
        } ?>
        <h3>Descargar Espacio.</h3>
        <?
        foreach ($ESPACIOS as $key => $espacio) {
            echo "<input type='radio' name='espacio' value='$key'> {$espacio->getDescripcion()}<br>";
        }
        echo "<input type='radio' name='espacio' value='3'> ERROR PROVOCADO<br>";
        ?>
        <button name="descargar">Descargar</button>
        <input type="checkbox" name="fichero"> <label for="">Mediante fichero</label>
    </form>

<?php

}

// Aqui escribiremos las funciones
