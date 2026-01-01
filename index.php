<?php
//Clases que se usan
require_once 'clases/Prestamo.php';
require_once 'clases/PrestamoPersonal.php';
require_once 'clases/PrestamoHipotecario.php';
require_once 'clases/ListaPrestamos.php';
require_once 'clases/ColeccionPrestamos.php';
session_start();

if (!isset($_SESSION['prestamos'])) {
    $_SESSION['prestamos'] = new ColeccionPrestamos();
} //Se agrega una nueva colección de prestamos a la sesion si no hay ninguna

$prestamos = $_SESSION['prestamos']; //se recupera la colección de la sesión

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion']; //En el formulario hay tres botones con mismo nombre pero distinto valor
    //$accion contiene el valor del boton pulsado

    //Agregar préstamo
    if ($accion === 'agregar') {

        $tipo = $_POST['tipo'];
        $capital = $_POST['capital'];
        $interes = $_POST['interes'];
        $plazo = $_POST['plazo'];

        $error = false; //si hay algún dato inválido, $error vale true e imprime el error

        if ($tipo === 'personal') {
            $error = $capital < 0 || $capital > 60000 || $interes < 5 || $interes > 15 || $plazo < 0 || $plazo > 10;
            $prestamo = new PrestamoPersonal($capital, $interes, $plazo);
        } else {
            $error = $capital < 0 || $capital > 250000 || $interes < 0.5 || $interes > 8 || $plazo < 0 || $plazo > 30;
            $prestamo = new PrestamoHipotecario($capital, $interes, $plazo);
        }

        if ($error) {
            echo "Datos no válidos."; //si es inválido, el préstamo no se inserta en la colección
        } else {
            $prestamos->insertar_prestamo($prestamo);
            echo "Cuota mensual: " . $prestamo->calcularCuota() . "€"; 
        }
    }

    //Comparar préstamos
    elseif ($accion === 'comparar') {

        if (count($prestamos->getPrestamos()) === 0) {
            echo "No hay préstamos";
        } else {
            $tabla = isset($_POST['ordenar_cuota'])? $prestamos->ordenar_por_cuota(): $prestamos->getPrestamos();
            //Se imprime la tabla con los préstamos ordenados o sin ordenar
            echo "<table border='1'>
            <tr>
                <th>Nombre</th><th>Tipo</th><th>Capital</th><th>Plazo</th><th>Fecha</th><th>Cuota</th>
            </tr>";

            foreach ($tabla as $p) {
                echo $p->imprimirFila(); //Se imprime la fila de cada préstamo
            }

            echo "</table>";
        }
    }

    //Eliminar préstamo
    elseif ($accion === 'eliminar') {

        if (count($prestamos->getPrestamos()) === 0) {
            echo "No hay préstamos para eliminar.";
        } else {
            $eliminado = $prestamos->eliminar_prestamo();
            echo "Préstamo eliminado:";
            //Se imprime una tabla con el préstamo eliminado solamente
            echo "<table border='1'>
            <tr>
                <th>Nombre</th><th>Tipo</th><th>Capital</th><th>Plazo</th><th>Fecha</th><th>Cuota</th>
            </tr>";
            echo $eliminado->imprimirFila();
            echo "</table>";
        }
    }

    $_SESSION['prestamos'] = $prestamos; //Se guardan los cambios en la sesión
}


?>

<!-- HTML del formulario -->
<!DOCTYPE html>
<html>
<head>
    <title>Calculadora de Préstamos</title>
</head>
<body>
    <h1>Calculadora de Préstamos</h1>
    <form method="post">
        <label>Tipo de Préstamo:
            <select name="tipo">
                <!-- se marca o no selected dependiendo de lo que haya en $_POST['tipo'] -->
                <option value="personal" <?= (($_POST['tipo'] ?? '') === 'personal') ? 'selected' : '' ?>>Préstamo Personal</option>
                <option value="hipotecario" <?= (($_POST['tipo'] ?? '') === 'hipotecario') ? 'selected' : '' ?>>Préstamo Hipotecario</option>
            </select>
        </label><br>
        <!-- se deja el valor del $_POST[] si existe -->
        <label>Capital inicial: <input type="number" name="capital" value="<?= $_POST['capital'] ?? '' ?>"></label><br>
        <label>Tasa de interés anual: <input type="number" name="interes" value="<?= $_POST['interes'] ?? '' ?>"></label><br>
        <label>Plazo en años: <input type="number" name="plazo" value="<?= $_POST['plazo'] ?? '' ?>"></label><br>
        <label>
            <input type="checkbox" name="ordenar_cuota">
            Ordenar por cuota
        </label>
        
        <button type="submit" name="accion" value="agregar">Agregar préstamo</button>
        <button type="submit" name="accion" value="comparar">Comparar Préstamos</button>
        <button type="submit" name="accion" value="eliminar">Eliminar primer préstamo</button>
    </form>
</body>
</html>
