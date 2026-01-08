<!DOCTYPE html>
<html>
<body>

<?php

$numero = 10;
$soma = 0;
$i = 1;

while ($i < $numero) {
    if ($numero % $i == 0) {
        $soma += $i; 
    }
    $i++;
}

if ($soma === $numero) {
    echo "$numero é um número perfeito.\n";
} else {
    echo "$numero não é um número perfeito.\n";
}
?>

<body>
<html>