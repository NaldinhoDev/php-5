
#Autor: Reginaldo de Oliveira   
#data : 17/09/2025

<?php
function valorF($preco, $desc = 10) {
    $valorDesc = $preco - ($preco * ($desc / 100));
    return $valorDesc;
}

// Programa principal
echo "Digite o valor da compra: ";
$preco = (float) trim(fgets(STDIN));

echo "Digite o desconto (% - deixe em branco para 10%): ";
$entradaDesc = trim(fgets(STDIN));
$desc = ($entradaDesc === "") ? 10 : (float) $entradaDesc;

$res = valorF($preco, $des);

echo "Valor final da compra com desconto de $desc%: R$ " . number_format($res, 2, ",", ".") . PHP_EOL;
?>