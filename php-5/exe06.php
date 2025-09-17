#Autor: Reginaldo de Oliveira   
#data : 17/09/2025

<?php
function maiorMenor($a, $b, $c) {
    $maior = $a;
    $menor = $a;

    if ($b > $maior) $maior = $b;
    if ($c > $maior) $maior = $c;

    if ($b < $menor) $menor = $b;
    if ($c < $menor) $menor = $c;

    return ["maior" => $maior, "menor" => $menor];
}

echo "Digite o primeiro número: ";
$n1 = (int) trim(fgets(STDIN));

echo "Digite o segundo número: ";
$n2 = (int) trim(fgets(STDIN));

echo "Digite o terceiro número: ";
$n3 = (int) trim(fgets(STDIN));

$resultado = maiorMenor($n1, $n2, $n3);

echo "Maior número: " . $resultado["maior"] . PHP_EOL;
echo "Menor número: " . $resultado["menor"] . PHP_EOL;
?>