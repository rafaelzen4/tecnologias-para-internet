<?php

// Exercício 1 - Contagem crescente

// Solicita um número ao usuário e converte para inteiro
$numero = (int) readline("Informe um número maior que zero: ");

// Validação
if ($numero <= 0) {

    echo "O número deve ser maior que zero." . PHP_EOL;

} else {

    // Contador começa em 1
    $contador = 1;

    // Enquanto o contador for menor ou igual ao número informado
    while ($contador <= $numero) {

        echo $contador . PHP_EOL;

        // Aumenta o contador em 1
        $contador++;
    }
}