<?php
// Função que cadastra 5 produtos com nome, preço e quantidade
function cadastrarProdutos() {
    $produtos = [];
    for ($i = 1; $i <= 5; $i++) {
        echo PHP_EOL . "--- Produto $i ---" . PHP_EOL;
        $nome = readline("Nome: ");
        $preco = (float) readline("Preço: ");
        $quantidade = (int) readline("Quantidade em estoque: ");

        $produtos[] = [
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ];
    }
    return $produtos;
}

// Função que lista todos os produtos
function listarProdutos($produtos) {
    echo PHP_EOL . "PRODUTOS" . PHP_EOL;
    foreach ($produtos as $produto) {
        echo $produto["nome"] . PHP_EOL;
        echo "Preço: R$ " . number_format($produto["preco"], 2, ',', '.') . PHP_EOL;
        echo "Estoque: " . $produto["quantidade"] . PHP_EOL;
    }
}

// Função que soma a quantidade total de unidades em estoque
function calcularUnidadesTotais($produtos) {
    $total = 0;
    foreach ($produtos as $produto) {
        $total = $total + $produto["quantidade"];
    }
    return $total;
}

// Função que calcula o valor financeiro total do estoque
function calcularValorEstoque($produtos) {
    $total = 0;
    foreach ($produtos as $produto) {
        $total = $total + ($produto["preco"] * $produto["quantidade"]);
    }
    return $total;
}

// Função que encontra o produto mais caro
function encontrarProdutoMaisCaro($produtos) {
    $maisCaro = $produtos[0];
    foreach ($produtos as $produto) {
        if ($produto["preco"] > $maisCaro["preco"]) {
            $maisCaro = $produto;
        }
    }
    return $maisCaro;
}

// Função que lista produtos com estoque abaixo de 5 unidades
function listarEstoqueBaixo($produtos) {
    echo PHP_EOL . "PRODUTOS COM ESTOQUE BAIXO" . PHP_EOL;
    foreach ($produtos as $produto) {
        if ($produto["quantidade"] < 5) {
            echo $produto["nome"] . PHP_EOL;
        }
    }
}

// Função que lista produtos que custam mais de R$ 100
function listarProdutosCaros($produtos) {
    echo PHP_EOL . "PRODUTOS COM PREÇO ACIMA DE R$ 100" . PHP_EOL;
    foreach ($produtos as $produto) {
        if ($produto["preco"] > 100) {
            echo $produto["nome"] . PHP_EOL;
        }
    }
}

// ===== Programa principal =====
$produtos = cadastrarProdutos();

echo PHP_EOL . "========= LOJA SENAC =========" . PHP_EOL;
listarProdutos($produtos);

$unidadesTotais = calcularUnidadesTotais($produtos);
$valorEstoque = calcularValorEstoque($produtos);
$maisCaro = encontrarProdutoMaisCaro($produtos);

echo "==============================" . PHP_EOL;
echo "Produtos cadastrados: " . count($produtos) . PHP_EOL;
echo "Unidades em estoque: $unidadesTotais" . PHP_EOL;
echo "Valor do estoque: R$ " . number_format($valorEstoque, 2, ',', '.') . PHP_EOL;
echo "Produto mais caro: " . $maisCaro["nome"] . PHP_EOL;

listarEstoqueBaixo($produtos);
listarProdutosCaros($produtos);