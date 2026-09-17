<?php

// MISSÃO 3 - SISTEMA DE ESTACIONAMENTO

// Entrada de dados
$cliente = readline("Digite o nome do cliente: ");
$placa = readline("Digite a placa do veículo: ");
$tipo = strtolower(readline("Digite o tipo do veículo (moto, carro ou suv): "));
$horas = (int) readline("Digite a quantidade de horas: ");

// Validação das horas
if ($horas <= 0) {

    echo PHP_EOL;
    echo "ERRO: A quantidade de horas deve ser maior que zero." . PHP_EOL;

} else {

    // Definição do valor por hora
    if ($tipo == "moto") {
        $valorHora = 5.00;
    } elseif ($tipo == "carro") {
        $valorHora = 8.00;
    } elseif ($tipo == "suv") {
        $valorHora = 12.00;
    } else {
        $valorHora = 0;
    }

    // Validação do tipo de veículo
    if ($valorHora == 0) {

        echo PHP_EOL;
        echo "ERRO: Tipo de veículo inválido." . PHP_EOL;
        echo "Informe moto, carro ou suv." . PHP_EOL;

    } else {

        // Geração automática do atendimento
        $numeroAtendimento = rand(1000, 9999);

        // Data atual
        $data = date("d/m/Y");

        // Cálculo do subtotal
        $subtotal = $horas * $valorHora;

        // Verificação do desconto
        if ($horas > 8) {
            $percentualDesconto = 10;
        } else {
            $percentualDesconto = 0;
        }

        // Cálculo do desconto
        $valorDesconto = $subtotal * ($percentualDesconto / 100);

        // Cálculo do total
        $totalFinal = $subtotal - $valorDesconto;

        // Resultado
        echo PHP_EOL;
        echo "===== ESTACIONAMENTO =====" . PHP_EOL;
        echo "Número do atendimento: " . $numeroAtendimento . PHP_EOL;
        echo "Data: " . $data . PHP_EOL;
        echo "Cliente: " . $cliente . PHP_EOL;
        echo "Placa: " . $placa . PHP_EOL;
        echo "Tipo do veículo: " . $tipo . PHP_EOL;
        echo "Quantidade de horas: " . $horas . PHP_EOL;
        echo "Valor por hora: R$ " . number_format($valorHora, 2, ',', '.') . PHP_EOL;
        echo "Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . PHP_EOL;
        echo "Desconto: " . $percentualDesconto . "%" . PHP_EOL;
        echo "Valor do desconto: R$ " . number_format($valorDesconto, 2, ',', '.') . PHP_EOL;
        echo "Total final: R$ " . number_format($totalFinal, 2, ',', '.') . PHP_EOL;
    }
}