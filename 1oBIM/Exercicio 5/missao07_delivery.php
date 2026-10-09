<?php
// Função que cadastra os itens do pedido
function cadastrarPedido() {
    $itens = [];
    $quantidadeItens = (int) readline("Quantos itens no pedido? ");

    for ($i = 1; $i <= $quantidadeItens; $i++) {
        echo PHP_EOL . "--- Item $i ---" . PHP_EOL;
        $produto = readline("Produto: ");
        $preco = (float) readline("Preço unitário: ");
        $quantidade = (int) readline("Quantidade: ");

        $itens[] = [
            "produto" => $produto,
            "preco" => $preco,
            "quantidade" => $quantidade
        ];
    }
    return $itens;
}

// Função que calcula o subtotal de UM item (preço x quantidade)
function calcularSubtotal($item) {
    return $item["preco"] * $item["quantidade"];
}

// Função que lista o pedido completo com os subtotais
function listarPedido($itens) {
    echo PHP_EOL . "===== PEDIDO =====" . PHP_EOL;
    foreach ($itens as $item) {
        $subtotal = calcularSubtotal($item);
        echo $item["produto"] . " " . $item["quantidade"] . " x R$ " . number_format($item["preco"], 2, ',', '.') . PHP_EOL;
        echo "Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . PHP_EOL;
    }
}

// Função que soma todos os subtotais para achar o total do pedido
function calcularTotal($itens) {
    $total = 0;
    foreach ($itens as $item) {
        $total = $total + calcularSubtotal($item);
    }
    return $total;
}

// Função que calcula o desconto (10% se total >= 100)
function calcularDesconto($total) {
    if ($total >= 100) {
        return $total * 0.10;
    } else {
        return 0;
    }
}

// Função que mostra o resumo final do pedido
function mostrarResumo($total, $desconto) {
    $totalComDesconto = $total - $desconto;
    echo PHP_EOL . "Total: R$ " . number_format($total, 2, ',', '.') . PHP_EOL;
    echo "Desconto: R$ " . number_format($desconto, 2, ',', '.') . PHP_EOL;
    echo "Total a pagar: R$ " . number_format($totalComDesconto, 2, ',', '.') . PHP_EOL;
}

// ===== Programa principal =====
$itens = cadastrarPedido();
listarPedido($itens);

$total = calcularTotal($itens);
$desconto = calcularDesconto($total);
mostrarResumo($total, $desconto);