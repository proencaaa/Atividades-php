<!DOCTYPE html>
<html>
<body>
<?php
$lado1 = 12;
$lado2 = 12;
$lado3 = 12;

$resultado = match(true) {
    $lado1 === $lado2 && $lado2 === $lado3 => "Equilátero",
    $lado1 === $lado2 || $lado2 === $lado3 || $lado1 === $lado3 => "Isósceles",
    $lado1 !== $lado2 && $lado2 !== $lado3 && $lado1 !== $lado3 => "Escaleno",
	
    default => "grau fora dos intervalos especificados",
};

echo $resultado;



	
?>

<body>
<html>