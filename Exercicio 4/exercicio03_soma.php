<?php

// Exercício 3 - Soma de 1 até N

// Solicita um número inteiro positivo
$numero = (int) readline("Informe um número maior que zero: ");

// Validação
if ($numero <= 0) {

    echo "O número deve ser maior que zero." . PHP_EOL;

} else {

    // Acumulador
    $soma = 0;

    // Contador
    for ($contador = 1; $contador <= $numero; $contador++) {

        // Soma o contador ao acumulador
        $soma = $soma + $contador;
    }

    // Exibe o resultado
    echo PHP_EOL;
    echo "A soma de 1 até " . $numero . " é " . $soma . "." . PHP_EOL;
}