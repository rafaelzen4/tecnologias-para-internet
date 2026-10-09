<?php

// Exercício 4 - Média de valores

// Inicializa o contador e o acumulador
$quantidade = 0;
$soma = 0;

// Solicita o primeiro número
$numero = (float) readline("Informe um número (0 para encerrar): ");

// Continua enquanto o número for diferente de zero
while ($numero != 0) {

    // Acumula o valor
    $soma = $soma + $numero;

    // Conta a quantidade de valores
    $quantidade++;

    // Solicita outro número
    $numero = (float) readline("Informe um número (0 para encerrar): ");
}

// Verifica se algum número foi informado
if ($quantidade > 0) {

    // Calcula a média
    $media = $soma / $quantidade;

    // Exibe os resultados
    echo PHP_EOL;
    echo "===== RESULTADO =====" . PHP_EOL;
    echo "Quantidade de valores: " . $quantidade . PHP_EOL;
    echo "Soma: " . number_format($soma, 2, ',', '.') . PHP_EOL;
    echo "Média: " . number_format($media, 2, ',', '.') . PHP_EOL;

} else {

    echo PHP_EOL;
    echo "Nenhum valor válido foi informado." . PHP_EOL;
}