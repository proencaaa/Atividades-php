<html>
<body>
<?php
$idade = 17;
	switch ($idade) {
    case ($idade >=0 and $idade <= 12):
        echo "é uma criança";
        break;
    case ($idade >=13 and $idade <= 17):
        echo "é um adolescente";
        break;
    case ($idade >=18 and $idade <= 64):
        echo "é um adulto";
        break;
	case ($idade >=64):
		echo "é um idoso";
		break;
}



	
?>

<body>
<html>