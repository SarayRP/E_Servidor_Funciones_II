<?php
declare(strict_types=1);
require_once 'funciones.php';

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero = $_POST["numero"];
    $resultado = sumaDigitos($numero);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Suma de digitos</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php require_once 'menu.php'; ?>

<div class="contenedor">

<form method="post">

<label>Numero</label>
<input type="text" name="numero" required>

<input type="submit" value="Calcular suma">

</form>

<div class="resultado">

<?php
if ($resultado !== "") {
    echo "La suma de los digitos es: " . $resultado;
}
?>

</div>

</div>

</body>
</html>