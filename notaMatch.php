<!DOCTYPE html>
<html>
<body>
<?php
$nota = 15;

$resultado = match(true) {
    $nota >= 90 and $nota <= 100 => "A (exelente)",
    $nota >= 80 and $nota <= 89 => "B (bom)",
	$nota >= 70 and $nota <= 79 => "C (regular)",
	$nota >= 60 and $nota <= 69 => "D (ruim)",
	$nota >= 0 and $nota <= 60 => "F (reprovado)",
	
    default => "nota fora dos intervalos especificados",
};

echo $resultado;



	
?>

<body>
<html>