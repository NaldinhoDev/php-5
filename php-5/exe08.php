#Autor: Reginaldo de Oliveira   
#data : 17/09/2025

<?php
// Função que calcula investimento com juros simples
function is($c, $tempo, $taxa = 5) {
    $js = $c * ($taxa / 100) * $tempo;
    $montante = $c + $js;
    return $montante;
}

// Programa principal
echo "Digite o c inicial: ";
$c = (float) trim(fgets(STDIN));

echo "Digite o tempo (em meses ou anos): ";
$tempo = (int) trim(fgets(STDIN));

echo "Digite a taxa de juros (% - deixe em branco para 5%): ";
$entradaTaxa = trim(fgets(STDIN));
$taxa = ($entradaTaxa === "") ? 5 : (float) $entradaTaxa;

$res = is($c, $tempo, $taxa);

echo "Montante final após $tempo períodos: R$ " . number_format($res, 2, ",", ".") . PHP_EOL;
?>