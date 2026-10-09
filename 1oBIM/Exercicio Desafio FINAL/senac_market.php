<?php
// ========================================================
// SENAC MARKET - Sistema de Registro de Venda
// ========================================================

// ----- Identificação da venda -----
function gerarIdVenda() {
    return str_pad(rand(0, 9999), 4, "0", STR_PAD_LEFT);
}

// ----- Dados do cliente -----
function coletarDadosCliente() {
    $nome = readline("Nome do cliente: ");
    $idade = (int) readline("Idade do cliente: ");
    $premiumResposta = strtolower(readline("Cliente premium? (sim/nao): "));
    $premium = ($premiumResposta === "sim");
    $formaPagamento = strtolower(readline("Forma de pagamento (pix/cartao/dinheiro): "));

    return [
        "nome" => $nome,
        "idade" => $idade,
        "premium" => $premium,
        "formaPagamento" => $formaPagamento
    ];
}

// ----- Cadastro de produtos -----
// Cadastra produtos até o usuário digitar ENCERRAR.
// Produtos com preço ou quantidade inválidos são avisados e ignorados,
// mas o cadastro continua normalmente.
function cadastrarProdutos() {
    $produtos = [];

    echo PHP_EOL . "Cadastro de produtos (digite ENCERRAR no nome para finalizar)" . PHP_EOL;

    while (true) {
        echo PHP_EOL . "--- Novo produto ---" . PHP_EOL;
        $nome = readline("Nome do produto: ");

        if (strtoupper($nome) === "ENCERRAR") {
            break;
        }

        $categoria = readline("Categoria: ");
        $preco = (float) readline("Preço unitário: ");
        $quantidade = (int) readline("Quantidade: ");

        // Validação: preço e quantidade precisam ser maiores que zero
        if ($preco <= 0 || $quantidade <= 0) {
            echo "Produto inválido (preço ou quantidade incorretos). Este produto foi ignorado." . PHP_EOL;
            continue;
        }

        $produtos[] = [
            "nome" => $nome,
            "categoria" => $categoria,
            "preco" => $preco,
            "quantidade" => $quantidade
        ];
    }

    return $produtos;
}

// ----- Cálculos sobre os produtos -----

// Subtotal de um único produto (preço x quantidade)
function calcularSubtotal($produto) {
    return $produto["preco"] * $produto["quantidade"];
}

// Quantidade de produtos diferentes cadastrados
function calcularQuantidadeProdutos($produtos) {
    return count($produtos);
}

// Soma de todas as quantidades (unidades totais vendidas)
function calcularUnidadesTotais($produtos) {
    $total = 0;
    foreach ($produtos as $produto) {
        $total = $total + $produto["quantidade"];
    }
    return $total;
}

// Valor bruto da compra (soma de todos os subtotais)
function calcularValorBruto($produtos) {
    $total = 0;
    foreach ($produtos as $produto) {
        $total = $total + calcularSubtotal($produto);
    }
    return $total;
}

// Produto com o maior preço unitário
function encontrarProdutoMaisCaro($produtos) {
    $maisCaro = $produtos[0];
    foreach ($produtos as $produto) {
        if ($produto["preco"] > $maisCaro["preco"]) {
            $maisCaro = $produto;
        }
    }
    return $maisCaro;
}

// Produto com o menor preço unitário
function encontrarProdutoMaisBarato($produtos) {
    $maisBarato = $produtos[0];
    foreach ($produtos as $produto) {
        if ($produto["preco"] < $maisBarato["preco"]) {
            $maisBarato = $produto;
        }
    }
    return $maisBarato;
}

// ----- Regras de desconto -----

// Calcula o percentual de desconto acumulado, considerando:
// faixa de valor bruto + cliente premium + pagamento pix + idade >= 60
function calcularPercentualDesconto($valorBruto, $cliente) {
    $percentual = 0;

    // Desconto pela faixa de valor da compra
    if ($valorBruto >= 1000) {
        $percentual = $percentual + 15;
    } elseif ($valorBruto >= 500) {
        $percentual = $percentual + 10;
    } elseif ($valorBruto >= 200) {
        $percentual = $percentual + 5;
    }

    // Regras adicionais e cumulativas
    if ($cliente["premium"]) {
        $percentual = $percentual + 3;
    }

    if ($cliente["formaPagamento"] === "pix") {
        $percentual = $percentual + 2;
    }

    if ($cliente["idade"] >= 60) {
        $percentual = $percentual + 2;
    }

    return $percentual;
}

// Valor efetivamente concedido em desconto
function calcularValorDesconto($valorBruto, $percentual) {
    return $valorBruto * ($percentual / 100);
}

// Valor final que o cliente vai pagar
function calcularValorFinal($valorBruto, $valorDesconto) {
    return $valorBruto - $valorDesconto;
}

// ----- Pagamento no cartão -----

// Mostra uma simulação de parcelamento de 1 a 6 vezes sobre o valor final
function simularParcelas($valorFinal) {
    echo PHP_EOL . "===== SIMULAÇÃO DE PARCELAMENTO =====" . PHP_EOL;
    for ($vezes = 1; $vezes <= 6; $vezes++) {
        $valorParcela = $valorFinal / $vezes;
        echo $vezes . "x de R$ " . number_format($valorParcela, 2, ',', '.') . PHP_EOL;
    }
}

// Pergunta e valida a quantidade de parcelas escolhida (máximo 6)
function escolherParcelas() {
    do {
        $parcelas = (int) readline("Em quantas parcelas (1 a 6)? ");
        if ($parcelas < 1 || $parcelas > 6) {
            echo "Quantidade de parcelas inválida. Escolha entre 1 e 6." . PHP_EOL;
        }
    } while ($parcelas < 1 || $parcelas > 6);

    return $parcelas;
}

// ----- Classificação da venda -----
function classificarVenda($valorFinal) {
    if ($valorFinal < 300) {
        return "VENDA PEQUENA";
    } elseif ($valorFinal < 1000) {
        return "VENDA MÉDIA";
    } else {
        return "VENDA DE ALTO VALOR";
    }
}

// ----- Exibição do comprovante -----
function exibirComprovante($idVenda, $data, $cliente, $produtos) {
    echo PHP_EOL . "============ COMPROVANTE DE VENDA ============" . PHP_EOL;
    echo "Venda: $idVenda" . PHP_EOL;
    echo "Data: $data" . PHP_EOL;
    echo "-----------------------------------------------" . PHP_EOL;
    echo "Cliente: " . $cliente["nome"] . PHP_EOL;
    echo "Idade: " . $cliente["idade"] . PHP_EOL;
    echo "Premium: " . ($cliente["premium"] ? "Sim" : "Não") . PHP_EOL;
    echo "Forma de pagamento: " . $cliente["formaPagamento"] . PHP_EOL;
    echo "-----------------------------------------------" . PHP_EOL;
    echo "PRODUTOS" . PHP_EOL;

    foreach ($produtos as $produto) {
        $subtotal = calcularSubtotal($produto);
        echo $produto["nome"] . " (" . $produto["categoria"] . ")" . PHP_EOL;
        echo "  Preço: R$ " . number_format($produto["preco"], 2, ',', '.') . PHP_EOL;
        echo "  Quantidade: " . $produto["quantidade"] . PHP_EOL;
        echo "  Subtotal: R$ " . number_format($subtotal, 2, ',', '.') . PHP_EOL;
    }
}

// ----- Exibição do relatório gerencial -----
function exibirRelatorio($produtos, $valorBruto, $percentual, $valorDesconto, $valorFinal) {
    $maisCaro = encontrarProdutoMaisCaro($produtos);
    $maisBarato = encontrarProdutoMaisBarato($produtos);
    $classificacao = classificarVenda($valorFinal);

    echo PHP_EOL . "============ RELATÓRIO GERENCIAL ============" . PHP_EOL;
    echo "Quantidade de produtos diferentes: " . calcularQuantidadeProdutos($produtos) . PHP_EOL;
    echo "Quantidade total de unidades: " . calcularUnidadesTotais($produtos) . PHP_EOL;
    echo "Produto mais caro: " . $maisCaro["nome"] . " (R$ " . number_format($maisCaro["preco"], 2, ',', '.') . ")" . PHP_EOL;
    echo "Produto mais barato: " . $maisBarato["nome"] . " (R$ " . number_format($maisBarato["preco"], 2, ',', '.') . ")" . PHP_EOL;
    echo "Valor bruto: R$ " . number_format($valorBruto, 2, ',', '.') . PHP_EOL;
    echo "Percentual de desconto: $percentual%" . PHP_EOL;
    echo "Valor concedido em desconto: R$ " . number_format($valorDesconto, 2, ',', '.') . PHP_EOL;
    echo "Valor final recebido: R$ " . number_format($valorFinal, 2, ',', '.') . PHP_EOL;
    echo "Classificação da venda: $classificacao" . PHP_EOL;
}

// ========================================================
// PROGRAMA PRINCIPAL
// ========================================================

$idVenda = gerarIdVenda();
$data = date("d/m/Y");

$cliente = coletarDadosCliente();
$produtos = cadastrarProdutos();

// Se nenhum produto válido foi cadastrado, encerra o programa
if (count($produtos) === 0) {
    echo PHP_EOL . "Nenhum produto válido foi cadastrado. Venda cancelada." . PHP_EOL;
    exit;
}

$valorBruto = calcularValorBruto($produtos);
$percentual = calcularPercentualDesconto($valorBruto, $cliente);
$valorDesconto = calcularValorDesconto($valorBruto, $percentual);
$valorFinal = calcularValorFinal($valorBruto, $valorDesconto);

// Se o pagamento for no cartão, mostra a simulação de parcelas
if ($cliente["formaPagamento"] === "cartao") {
    $parcelasEscolhidas = escolherParcelas();
    simularParcelas($valorFinal);
    echo PHP_EOL . "Parcelamento escolhido: " . $parcelasEscolhidas . "x" . PHP_EOL;
}

exibirComprovante($idVenda, $data, $cliente, $produtos);
exibirRelatorio($produtos, $valorBruto, $percentual, $valorDesconto, $valorFinal);