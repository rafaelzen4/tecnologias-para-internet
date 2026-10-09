<?php

php exercicio02_tabuada.php// Exercício 2 - Tabuada

// Solicita um número inteiro
$numero = (int) readline("Informe um número para a tabuada: ");

echo PHP_EOL;
echo "===== TABUADA =====" . PHP_EOL;

// Repetição de 1 até 10
for ($contador = 1; $contador <= 10; $contador++) {

    // Calcula a multiplicação
    $resultado = $numero * $contador;

    // Exibe a operação
    echo $numero . " x " . $contador . " = " . $resultado . PHP_EOL;
}