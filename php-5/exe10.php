#Autor: Reginaldo de Oliveira   
#data : 17/09/2025

<?php

function tabuada($num, $limite) {
    echo "Tabuada do $num até $limite:" . PHP_EOL;
    for ($i = 1; $i <= $limite; $i++) {
        echo "$num x $i = " . ($num * $i) . PHP_EOL;
    }
}

// Programa principal
echo "Digite um número para ver a tabuada: ";
$numero = (int) trim(fgets(STDIN));

echo "Digite o limite da tabuada: ";
$limite = (int) trim(fgets(STDIN));

tabuada($numero, $limite);
?>