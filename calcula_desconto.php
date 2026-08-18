<?php

$preco = 50;
$quantidade = 5;

$total = $preco * $quantidade;

if ($total >= 200) {
    $valorFinal = $total - ($total * 0.10);
} else {
    $valorFinal = $total;
}

echo "Valor total: R$ " . $total . "<br>";
echo "Valor final: R$ " . $valorFinal;
