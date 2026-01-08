<!DOCTYPE html>
<html>
<body>
<?php

$senha = "1234";
$senha2 = "";


do {
    
    $senha2 = readline("Digite a senha: ");
    
    if ($senha2 === $senha) {
        echo "Acesso concedido!\n";
    } else {
        echo "Senha incorreta. Tente novamente.<br>";
    }
} while ($senha2 !== $senha);
?>

<body>
<html>