<?php
declare(strict_types=1);
require_once 'funciones.php';

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero = $_POST["numero"];
    $divisor = (int)$_POST["divisor"];

    if (esDivisible($numero, $divisor)) {
        $resultado = "El numero $numero SI es divisible entre $divisor";
    } else {
        $resultado = "El numero $numero NO es divisible entre $divisor";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Divisibilidad</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php require_once 'menu.php'; ?>

<div class="contenedor">

<form method="post">

<label>Numero</label>
<input type="text" name="numero" required>

<label>Divisor</label>
<input type="number" name="divisor" min="2" max="11" required>

<input type="submit" value="Comprobar">

</form>

<div class="resultado">
<?php echo $resultado; ?>
</div>

</div>

</body>
</html>