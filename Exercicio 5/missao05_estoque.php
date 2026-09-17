<?php
// Função para cadastrar 5 produtos com nome, preço e quantidade
function cadastrarProdutos() {
    $produtos = [];
    for ($i = 1; $i <= 5; $i++) {
        echo PHP_EOL . "--- Produto $i ---" . PHP_EOL;
        $nome = readline("Nome do produto: ");
        $preco = (float) readline("Preço: ");
        $quantidade = (int) readline("Quantidade em estoque: ");

        $produto = [
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ];

        $produtos[] = $produto;
    }
    return $produtos;
}

// Função que calcula o valor em estoque de UM produto (preço x quantidade)
function calcularValorProduto($produto) {
    return $produto["preco"] * $produto["quantidade"];
}

// Função que lista o estoque completo, usando foreach e a função acima
function listarEstoque($produtos) {
    echo PHP_EOL . "===== ESTOQUE =====" . PHP_EOL;
    foreach ($produtos as $produto) {
        $valorProduto = calcularValorProduto($produto);
        echo $produto["nome"] . PHP_EOL;
        echo "Preço: R$ " . number_format($produto["preco"], 2, ',', '.') . PHP_EOL;
        echo "Quantidade: " . $produto["quantidade"] . PHP_EOL;
        echo "Valor em estoque: R$ " . number_format($valorProduto, 2, ',', '.') . PHP_EOL;
        echo "---------------------" . PHP_EOL;
    }
}

// Função que soma o valor de estoque de TODOS os produtos
function calcularValorEstoque($produtos) {
    $total = 0;
    foreach ($produtos as $produto) {
        $total = $total + calcularValorProduto($produto);
    }
    return $total;
}

// ===== Programa principal =====
$produtos = cadastrarProdutos();
listarEstoque($produtos);

$valorTotal = calcularValorEstoque($produtos);
echo PHP_EOL . "Valor financeiro total do estoque: R$ " . number_format($valorTotal, 2, ',', '.') . PHP_EOL;

