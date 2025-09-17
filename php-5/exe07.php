#Autor: Reginaldo de Oliveira   
#data : 17/09/2025

<?php
function ehPrimo($n) {
    if ($n < 2) return false;

    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }
    return true;
}


echo "Digite um número: ";
$num = (int) trim(fgets(STDIN));

if (ehPrimo($num)) {
    echo "$num é primo!" . PHP_EOL;
} else {
    echo "$num NÃO é primo!" . PHP_EOL;
}
?>