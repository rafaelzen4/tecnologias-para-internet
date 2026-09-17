<?php
// Produtos já cadastrados no sistema (dados fixos, conforme o enunciado)
$produtos = [
    ["nome" => "Notebook", "preco" => 3500],
    ["nome" => "Mouse", "preco" => 80],
    ["nome" => "Teclado", "preco" => 150]
];

// Função que cadastra as vendas (produto + quantidade)
function cadastrarVendas() {
    $vendas = [];
    $quantidadeVendas = (int) readline("Quantas vendas deseja cadastrar? ");

    for ($i = 1; $i <= $quantidadeVendas; $i++) {
        echo PHP_EOL . "--- Venda $i ---" . PHP_EOL;
        $produto = readline("Nome do produto vendido: ");
        $quantidade = (int) readline("Quantidade: ");

        $vendas[] = [
            "produto" => $produto,
            "quantidade" => $quantidade
        ];
    }
    return $vendas;
}

// Função que busca o preço de um produto pelo nome, percorrendo o array de produtos
function buscarProduto($produtos, $nomeProduto) {
    foreach ($produtos as $produto) {
        if ($produto["nome"] === $nomeProduto) {
            return $produto; // encontrou: retorna o produto (com o preço)
        }
    }
    return null; // não encontrou
}

// Função que calcula o total de uma venda (preço do produto x quantidade vendida)
function calcularVenda($produto, $quantidade) {
    return $produto["preco"] * $quantidade;
}

// Função que lista todas as vendas, buscando o preço de cada produto
function listarVendas($produtos, $vendas) {
    echo PHP_EOL . "========== VENDAS ==========" . PHP_EOL;
    foreach ($vendas as $venda) {
        $produtoEncontrado = buscarProduto($produtos, $venda["produto"]);

        if ($produtoEncontrado !== null) {
            $totalVenda = calcularVenda($produtoEncontrado, $venda["quantidade"]);
            echo $produtoEncontrado["nome"] . PHP_EOL;
            echo "Quantidade: " . $venda["quantidade"] . PHP_EOL;
            echo "Valor unitário: R$ " . number_format($produtoEncontrado["preco"], 2, ',', '.') . PHP_EOL;
            echo "Total: R$ " . number_format($totalVenda, 2, ',', '.') . PHP_EOL;
        } else {
            echo "Produto '" . $venda["produto"] . "' não encontrado." . PHP_EOL;
        }
    }
}

// Função que calcula o faturamento total somando todas as vendas
function calcularFaturamento($produtos, $vendas) {
    $faturamento = 0;
    foreach ($vendas as $venda) {
        $produtoEncontrado = buscarProduto($produtos, $venda["produto"]);
        if ($produtoEncontrado !== null) {
            $faturamento = $faturamento + calcularVenda($produtoEncontrado, $venda["quantidade"]);
        }
    }
    return $faturamento;
}

// Função que mostra o relatório final
function mostrarRelatorio($faturamento) {
    echo "============================" . PHP_EOL;
    echo "Faturamento: R$ " . number_format($faturamento, 2, ',', '.') . PHP_EOL;
}

// ===== Programa principal =====
$vendas = cadastrarVendas();
listarVendas($produtos, $vendas);
$faturamento = calcularFaturamento($produtos, $vendas);
mostrarRelatorio($faturamento);