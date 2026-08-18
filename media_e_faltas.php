<?php

$media = 7.5;
$faltas = 10;

if ($media >= 6.0 && $faltas <= 15) {
    $resultado = "Aprovado";
} else {
    $resultado = "Reprovado";
}

echo "Média Final: " . $media . "<br>";
echo "Quantidade de Faltas: " . $faltas . "<br>";
echo "Resultado: " . $resultado;
