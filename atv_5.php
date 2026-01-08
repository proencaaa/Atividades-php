<!DOCTYPE html>
<html>
<body>

<?php
$numero = 10;

while ($numero < 0) {
    $numero = (int)readline("Digite um número inteiro positivo: ");
    
    if ($numero < 0) {
        echo "Por favor, insira um número positivo.\n";
    }
}

$fatorial = 1;

if ($numero === 0 || $numero === 1) {
    $fatorial = 1; 
} else {
    $i = $numero;
    while ($i > 1) {
        $fatorial *= $i; 
        $i--; 
    }
}

echo "O fatorial de $numero é $fatorial.\n";
?>

<body>
<html>