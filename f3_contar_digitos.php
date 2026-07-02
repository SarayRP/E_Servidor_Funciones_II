<?php
declare(strict_types=1);
require_once 'funciones.php';

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero = $_POST["numero"];
    $resultado = contarDigitos($numero);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>contar digitos</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php require_once 'menu.php'; ?>

<div class="contenedor">

<form method="post">

<label>Numero</label>
<input type="text" name="numero" required>

<input type="submit" value="Contar digitos">

</form>

<div class="resultado">

<?php
if ($resultado !== "") {
    echo "El numero tiene " . $resultado . " digitos";
}
?>

</div>

</div>

</body>
</html>