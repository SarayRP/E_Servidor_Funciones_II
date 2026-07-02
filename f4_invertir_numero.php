<?php
declare(strict_types=1);
require_once 'funciones.php';

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero = $_POST["numero"];
    $resultado = invertirNumero($numero);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Invertir numero</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<?php require_once 'menu.php'; ?>

<div class="contenedor">

<form method="post">

<label>Numero</label>
<input type="text" name="numero" required>

<input type="submit" value="Invertir numero">

</form>

<div class="resultado">

<?php
if ($resultado !== "") {
    echo "Numero invertido: " . $resultado;
}
?>

</div>

</div>

</body>
</html>