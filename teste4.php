<!DOCTYPE html>
<html>
<body>
<?php

$contador = 0;

function incrementa_contador () {
	static $contador = 1;
	echo $contador;
	$contador ++;
}

incrementa_contador(); 

incrementa_contador();

incrementa_contador();


?>

<body>
<html>