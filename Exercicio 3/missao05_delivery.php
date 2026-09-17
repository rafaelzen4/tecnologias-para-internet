<?php

// MISSÃO 5 - SISTEMA DE PEDIDO DELIVERY

// Entrada de dados
$cliente = readline("Digite o nome do cliente: ");
$produto = readline("Digite o produto: ");
$valorUnitario = (float) readline("Digite o valor unitário: ");
$quantidade = (int) readline("Digite a quantidade: ");
$pagamento = readline("Digite a forma de pagamento: ");
$distancia = (float) readline("Digite a distância da entrega em km: ");

// Validação dos dados
if ($valorUnitario <= 0 || $quantidade <= 0 || $distancia < 0) {

    echo PHP_EOL;
    echo "ERRO: Os dados informados são inválidos." . PHP_EOL;
    echo "O valor unitário deve ser maior que zero." . PHP_EOL;
    echo "A quantidade deve ser maior que zero." . PHP_EOL;
    echo "A distância não pode ser negativa." . PHP_EOL;

} else {

    // Geração automática do código do pedido
    $codigoPedido = rand(10000, 99999);

    // Geração da data do pedido
    $dataPedido = date("d/m/Y");

    // Cálculo do subtotal
    $subtotal = $valorUnitario * $quantidade;

    // Cálculo do frete
    if ($distancia <= 3) {
        $frete = 5.00;
    } elseif ($distancia <= 8) {
        $frete = 10.00;
    } else {
        $frete = 18.00;
    }

    // Definição do desconto de acordo com o subtotal
    if ($subtotal >= 200) {
        $percentualDesconto = 10;
    } elseif ($subtotal >= 100) {
        $percentualDesconto = 5;
    } else {
        $percentualDesconto = 0;
    }

    // Verificação do pagamento PIX
    // A atividade exige comparação estrita com ===
    if ($pagamento === "pix") {
        $percentualDesconto = $percentualDesconto + 2;
    }

    // Cálculo do valor do desconto
    $valorDesconto = $subtotal * ($percentualDesconto / 100);

    // Cálculo do valor total
    $totalPedido = $subtotal - $valorDesconto + $frete;

    // Resultado
    echo PHP_EOL;
    echo "===== PEDIDO DELIVERY =====" . PHP_EOL;
    echo "Código do pedido: " . $codigoPedido . PHP_EOL;
    echo "Data: " . $dataPedido . PHP_EOL;
    echo "Cliente: " . $cliente . PHP_EOL;
    echo "Produto: " . $produto . PHP_EOL;
    echo "Quantidade: " . $quantidade . PHP_EOL;
    echo "Valor unitário: R$ " . number_format($valorUnitario, 2, ',', '.') . PHP_EOL;
    echo "Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . PHP_EOL;
    echo "Distância: " . number_format($distancia, 2, ',', '.') . " km" . PHP_EOL;
    echo "Frete: R$ " . number_format($frete, 2, ',', '.') . PHP_EOL;
    echo "Forma de pagamento: " . $pagamento . PHP_EOL;
    echo "Percentual de desconto: " . $percentualDesconto . "%" . PHP_EOL;
    echo "Valor do desconto: R$ " . number_format($valorDesconto, 2, ',', '.') . PHP_EOL;
    echo "Valor total do pedido: R$ " . number_format($totalPedido, 2, ',', '.') . PHP_EOL;
}