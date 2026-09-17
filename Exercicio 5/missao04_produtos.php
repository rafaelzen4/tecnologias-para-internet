<?php
// Função para cadastrar 5 produtos usando arrays associativos
function cadastrarProdutos() {
    $produtos = [];
    for ($i = 1; $i <= 5; $i++) {
        echo PHP_EOL . "--- Produto $i ---" . PHP_EOL;
        $nome = readline("Nome do produto: ");
        $preco = (float) readline("Preço: ");

        $produto = [
            "nome" => $nome,
            "preco" => $preco
        ];

        $produtos[] = $produto;
    }
    return $produtos;
}

// Função para listar todos os produtos usando foreach
function listarProdutos($produtos) {
    echo PHP_EOL . "===== PRODUTOS CADASTRADOS =====" . PHP_EOL;
    foreach ($produtos as $produto) {
        echo $produto["nome"] . " - R$ " . number_format($produto["preco"], 2, ',', '.') . PHP_EOL;
    }
}

// Função para calcular a soma total dos preços
function calcularTotal($produtos) {
    $soma = 0;
    foreach ($produtos as $produto) {
        $soma = $soma + $produto["preco"];
    }
    return $soma;
}

// Função para calcular o preço médio
function calcularMedia($produtos) {
    $total = calcularTotal($produtos);
    $media = $total / count($produtos);
    return $media;
}

// Função para listar produtos que custam R$ 100 ou mais
function listarProdutosCaros($produtos) {
    echo PHP_EOL . "===== PRODUTOS COM PREÇO >= R$ 100 =====" . PHP_EOL;
    foreach ($produtos as $produto) {
        if ($produto["preco"] >= 100) {
            echo $produto["nome"] . " - R$ " . number_format($produto["preco"], 2, ',', '.') . PHP_EOL;
        }
    }
}

// ===== Programa principal =====
$produtos = cadastrarProdutos();
listarProdutos($produtos);

$quantidade = count($produtos);
$total = calcularTotal($produtos);
$media = calcularMedia($produtos);

echo PHP_EOL . "Quantidade de produtos: $quantidade" . PHP_EOL;
echo "Soma dos preços: R$ " . number_format($total, 2, ',', '.') . PHP_EOL;
echo "Preço médio: R$ " . number_format($media, 2, ',', '.') . PHP_EOL;

listarProdutosCaros($produtos);