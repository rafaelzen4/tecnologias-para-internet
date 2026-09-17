<?php

// MISSÃO 4 - SIMULADOR DE EMPRÉSTIMO

// Entrada de dados
$cliente = readline("Digite o nome do cliente: ");
$salario = (float) readline("Digite o salário mensal: ");
$valorSolicitado = (float) readline("Digite o valor do empréstimo solicitado: ");
$parcelas = (int) readline("Digite a quantidade de parcelas: ");

// Validação dos dados
if ($salario <= 0 || $valorSolicitado <= 0 || $parcelas <= 0) {

    echo PHP_EOL;
    echo "ERRO: Os dados informados devem ser maiores que zero." . PHP_EOL;

} else {

    // Geração automática do código
    $codigo = rand(10000, 99999);

    // Cálculo do valor da parcela
    $valorParcela = $valorSolicitado / $parcelas;

    // Cálculo do limite de comprometimento
    $limiteParcela = $salario * 0.30;

    // Análise do empréstimo
    if ($valorParcela <= $limiteParcela) {
        $resultado = "EMPRÉSTIMO PRÉ-APROVADO";
    } else {
        $resultado = "EMPRÉSTIMO NÃO APROVADO";
    }

    // Resultado
    echo PHP_EOL;
    echo "===== SIMULAÇÃO DE EMPRÉSTIMO =====" . PHP_EOL;
    echo "Código da simulação: " . $codigo . PHP_EOL;
    echo "Cliente: " . $cliente . PHP_EOL;
    echo "Salário: R$ " . number_format($salario, 2, ',', '.') . PHP_EOL;
    echo "Valor solicitado: R$ " . number_format($valorSolicitado, 2, ',', '.') . PHP_EOL;
    echo "Quantidade de parcelas: " . $parcelas . PHP_EOL;
    echo "Valor da parcela: R$ " . number_format($valorParcela, 2, ',', '.') . PHP_EOL;
    echo "Limite de comprometimento: R$ " . number_format($limiteParcela, 2, ',', '.') . PHP_EOL;
    echo "Resultado: " . $resultado . PHP_EOL;
}